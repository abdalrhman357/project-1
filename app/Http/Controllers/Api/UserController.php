<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmailCode;
use App\Models\Log_record;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Str;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['register', 'login', 'forgetPassword', 'resetPassword']]);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    /* The parameter isItFirstStep is always required to be assigned, and it be assigned 1 or 0:
     if isItFirstStep == 1 :
     The parameters that are required to be assigned: first_name, email, password, isItFirstStep
     The parameters that can be assigned as null: last_name, personal_photo

     and if isItFirstStep == 0 :
     The parameters that are required to be assigned: email (Be assigned by front-end team), code
    */
    public function register(Request $request)
    {
        $isItFirstStep = ($request->isItFirstStep === '1' || $request->isItFirstStep === 1);
        if ($isItFirstStep) {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|between:2,30',
                'last_name' => 'nullable|string|between:2,30',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8',
                'FSM_Token' => 'required|string',
                'personal_photo' => 'nullable|image',
            ]);
            if ($validator->fails())
                return response()->json($validator->errors(), 422);

            $photoPath = null;
            if ($request->hasFile('personal_photo')) {
                $nameOfPhoto = $request->file('personal_photo')->getClientOriginalName();
                $pathOfPhoto = $request->file('personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
                $photoPath = '/' . $pathOfPhoto;
            }

            $code = random_int(100000, 999999);
            Cache::put($request->email, [
                'code' => $code,
                'data' => [
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'FSM_Token' => $request->FSM_Token,
                    'password' => $request->password,
                    'personal_photo' => $photoPath ?? null,
                ],
            ], now()->addDays(1));
            Mail::to($request->email)->send(new VerifyEmailCode($code));
            return response()->json([
                'message' => 'Verification code has been sent to your email.'
            ], 200);
        } else {

            $validator = Validator::make($request->all(), [
                'code' => 'required|digits:6',
                'email' => 'required|email|unique:users'
            ]);
            $cached = Cache::get($request->email);

            if ((!$cached) || ($cached['code'] != $request->code))
                return response()->json([
                    'message' => 'The verification code is wrong or has expired!.'
                ], 400);

            $data = $cached['data'];
            $customer = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'FSM_Token' => $data['FSM_Token'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'customer',
                'created_at' => now(),
            ]);

            if ($data['personal_photo'])
                $customer->personal_photo = $data['personal_photo'];

            $customer->save();
            Cache::forget($request->email);

            return response()->json([
                'message' => 'Customer registered successfully✔.',
                'Customer' => $customer
            ], 200);
        }
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: email, password

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $user = User::where('email', $request->email)->first();
        if (is_null($user))
            return response()->json([
                'error' => 'user not found!.',
            ], 404);

        if (!Hash::check($request->password, $user->password))
            return response()->json([
                'error' => 'Uncorrect password!.',
            ], 401);

        $token = auth()->attempt($validator->validated());

        $user = User::where('email', $request->email)->first();
        $logKey = Str::random(10);
        Log_record::create([
            'user_id' => $user->id,
            'logging_in_time' => now(),
            'log_key' => $logKey
        ]);
        $user->log_key = $logKey;
        $user->save();

        return response()->json([
            // Here if the Role is 'customer', the front-end team will take him to customer_interface,
            // and if the Role is 'delivery', then front-end team will take him to delivery_interface,
            // and if the Role is 'wallet_employee', then front-end team will take him to walletEmployee_interface.

            'Role' => $user->role,
            'token' => $this->getToken($token)
        ]);

    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    /* The parameter isItFirstStep is always required to be assigned, and it be assigned 1 or 0:
       if isItFirstStep == 1 :
       The parameters that are required to be assigned: email

       and if isItFirstStep == 0 :
       The parameters that are required to be assigned: email (Be assigned by front-end team), code
    */

    public function forgetPassword(Request $request)
    {
        $isItFirstStep = (($request->isItFirstStep === '1') || ($request->isItFirstStep === 1));
        if ($isItFirstStep) {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:users,email'
            ]);
            if ($validator->fails())
                return response()->json($validator->errors(), 422);

            $code = random_int(100000, 999999);
            Mail::to($request->email)->send(new VerifyEmailCode($code));
            Cache::put($request->email, [
                'email' => $request->email,
                'code' => $code,
            ], now()->addDays(1));
            return response()->json([
                'message' => 'Verification code has been sent to your email.'
            ], 202);
        } else {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:users,email',
                'code' => 'required|digits:6',
            ]);
            if ($validator->fails())
                return response()->json($validator->errors(), 422);

            $cached = Cache::get($request->email);
            if ((!$cached) || ($cached['code'] != $request->code))
                return response()->json([
                    'message' => 'Verification code is wrong or has expired.'
                ], 400);

            $user = User::where('email', $request->email)->first();
            $token = auth()->login($user);

            Cache::forget($request->email);

            return response()->json([
                // Here if the Role is 'customer', the front-end team will take him to customer_interface,
                // and if the Role is 'delivery', then front-end team will take him to delivery_interface.
                'Role' => $user->role,
                'token' => $this->getToken($token)
            ]);
        }
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are requierd to be assigned: email, password

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'message' => 'Password has been updated successfuly✔.'
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here.. nothing else.

    public function showCustomerProfile()
    {
        return response()->json(auth()->user());
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // This function therefor we need it later.
    // token is required here.. nothing else.

    public function refresh()
    {
        return $this->getToken(auth()->refresh());
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here.. nothing else.

    public function logout()
    {
        $log = Log_record::where('user_id', auth()->id())
            ->where('log_key', auth()->user()->log_key)
            ->first();
        $log->logging_out_time = now();
        $log->log_key = null;
        $log->save();

        $user = auth()->user();
        $user->log_key = null;
        $user->save();

        auth()->logout();
        return response()->json([
            'message' => 'Logged out successfully✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here!
    // The parameters that are required to be assigned: token

    public function getToken($token)
    {
        return response()->json(
            [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
                'user' => auth()->user()
            ]
        );
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here!
    // The parameters that can be assigned as null: first_name, last_name, password, personal_photo

    public function editCustomerProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string|between:2,30',
            'last_name' => 'nullable|string|between:2,30',
            'password' => 'nullable|string|min:8',
            'personal_photo' => 'nullable|image'
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $user = auth()->user();
        $user->first_name = $request->first_name ?? $user->first_name;
        $user->last_name = $request->last_name ?? $user->last_name;
        $user->password = Hash::make($request->password) ?? $user->password;
        if ($request->hasFile('personal_photo')) {
            $nameOfPhoto = $request->file('personal_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
            $user->personal_photo = '/' . $pathOfPhoto;
        }
        $user->save();

        return response()->json([
            'message' => 'user profile has been updated successfuly✔.',
            'user' => $user
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here.. nothing else

    public function viewAllCustomers(Request $request)
    {
        $customers = User::where('role', 'customer')->get();
        if ($customers->isEmpty())
            return response()->json([
                'message' => 'There are no customer in resturant system to be displayed.',
            ], 404);
        return $customers;
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here..
    // The parameters that are required to be assigned: customerId

    public function deleteCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customerId' => 'required|integer|min:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $customerToDelete = User::find($request->customerId);
        if ((is_null($customerToDelete)) || ($customerToDelete->role != 'customer'))
            return response()->json([
                'message' => 'Customer not exists!.'
            ], 404);
        $customerToDelete->delete();

        return response()->json([
            'message' => 'Customer has been deleted successfuly✔.',
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

}
