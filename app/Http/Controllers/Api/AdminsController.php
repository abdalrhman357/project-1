<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverPayment;
use App\Models\Log_record;
use App\Models\SpecialDiscount;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator ;
//use Validator;

class AdminsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // parameters that are required to be assigned: choice_number

    public function checkAdminAccess(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'choice_number' => 'required|integer|min:1'
        ]);

        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $user = auth()->user();
        if ($user->role != 'admin')
            return response()->json([
                'error' => 'Admin not found!.',
            ], 404);

        $permissionArray = $user->permissions_array;

        $flag = false;

        foreach ($permissionArray as $per)
            if ($per == $request->choice_number) {
                $flag = true;
                break;
            }

        if ($flag === false)
            return response()->json([
                'message' => 'This admin doesn\'t have permission access to this choice!'
            ], 403);

        return response()->json([
            'message' => 'Succeeded ✔, Admin has permission access to this choice.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: first_name, last_name, email, password, permissions_array
    // Parameters that can be null: personal_photo

    public function addNewAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|between:2,30',
            'last_name' => 'required|string|between:2,30',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'personal_photo' => 'nullable|image',
            'permissions_array' => 'required|array',
            'permissions_array.*' => 'integer|min:1',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $photoPath = null;
        if ($request->hasFile('personal_photo')) {
            $nameOfPhoto = $request->file('personal_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
            $photoPath = '/' . $pathOfPhoto;
        }

        $newAdmin = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'permissions_array' => $request->permissions_array,
            'email_verified_at' => now(),
        ]);
        if ($photoPath != null) {
            $newAdmin->personal_photo = $photoPath;
            $newAdmin->save();
        }
        return response()->json([
            'message' => 'Succeeded ✔, New admin added succussfully into resturant system.',
            'new_admin' => $newAdmin
        ], 201);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: admin_id
    // Parameters that can be null:  new_first_name, new_last_name, new_password, new_personal_photo, new_permissions_array

    public function editAdminInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_id' => 'required|integer|exists:users,id',
            'new_first_name' => 'nullable|string|between:2,30',
            'new_last_name' => 'nullable|string|between:2,30',
            'new_password' => 'nullable|string|min:8',
            'new_personal_photo' => 'nullable|image',
            'new_permissions_array' => 'nullable|array',
            'new_permissions_array.*' => 'integer|min:1',
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $adminToEdit = User::find($request->admin_id);
        if ($adminToEdit->role != 'admin')
            return response()->json([
                'message' => 'Failed! He/She is not an admin! He/She is ' . $adminToEdit->role
            ], 400);

        $adminToEdit->first_name = $request->new_first_name ?? $adminToEdit->first_name;
        $adminToEdit->last_name = $request->new_last_name ?? $adminToEdit->last_name;
        $adminToEdit->password = Hash::make($request->new_password) ?? $adminToEdit->password;
        $adminToEdit->permissions_array = $request->new_permissions_array ?? $adminToEdit->permissions_array;
        if ($request->hasFile('new_personal_photo')) {
            $nameOfPhoto = $request->file('new_personal_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('new_personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
            $adminToEdit->personal_photo = '/' . $pathOfPhoto;
        }
        $adminToEdit->save();

        return response()->json([
            'message' => 'Admin info has been updated successfuly ✔.',
            'new_admin_info' => $adminToEdit
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: admin_id

    public function deleteAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_id' => 'required|integer|exists:users,id'
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $adminToDelete = User::find($request->admin_id);
        if ($adminToDelete->role != 'admin')
            return response()->json([
                'message' => 'Failed! He/She is not an admin, He/She is ' . $adminToDelete->role
            ], 400);

        $adminToDelete->delete();

        return response()->json([
            'message' => 'Admin deleted successfuly ✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
    // Search for a user
    // token is required here
    // The parameters that are required to be assigned: first_name

    public function searchForUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|min:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $user = User::where('first_name', 'LIKE', '%' . $request->first_name . '%')->get();
        if (is_null($user))
            return response()->json([
                'message' => 'No resaults found!'
            ], 404);

        return response()->json([
            'message' => 'Succeeded ✔',
            'resaults' => $user
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewAllAdmins()
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty())
            return response()->json([
                'message' => 'No admins found!'
            ], 404);

        return response()->json([
            'message' => 'Succeeded ✔',
            'admins' => $admins
        ], 200);

    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewLogRecords()
    {
        $logs = Log_record::all();
        if ($logs->isEmpty())
            return response()->json([
                'message' => 'No log-in records made yet in resturant system'
            ], 404);

        $user = null;
        $logsArray = [];
        foreach ($logs as $log) {
            $user = User::find($log->user_id);
            $logsArray[] = [
                'log_id' => $log->id,
                'user_name' => $user->first_name . ' ' . $user->last_name,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'logging_in_time' => $log->logging_in_time,
                'logging_out_time' => $log->logging_out_time
            ];
        }

        return response()->json([
            'message' => 'Succeeded ✔',
            'logs' => $logsArray
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
public function getAllDueOrdersFromTheDriver()
{
    $DueOrders = DriverPayment::with('driver')
        ->where('status_payment', 'pending')
        ->get()
        ->groupBy('delivery_driver_id');

    if ($DueOrders->isEmpty()) {
        return response()->json(['message' => 'There are no outstanding orders from delivery drivers.'], 200);
    }

    $renamed = [];

    foreach ($DueOrders as $driverId => $orders) {
        $driver = $orders->first()->driver;
        $driverName = $driver ? $driver->first_name . ' ' . $driver->last_name : "Unknown Driver";

        $key = $driverName;

        $cleanedOrders = $orders->map(function ($order) {
            // استثناء العلاقة driver من النتيجة
            return collect($order)->except(['delivery_driver_id', 'driver']);
        });

        $renamed[$key] = $cleanedOrders;
    }

    return response()->json($renamed, 200);
}


    public function confirmDriverPaymentReceived(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'delivery_driver_id' => 'required|exists:users,id'
        ]);
        if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }
        $driver = User::findOrFail($request->delivery_driver_id);

        $payments = $driver->driverPayments()->where('status_payment', 'pending')->get();
        if($payments->isEmpty())
            return response()->json(['message' => 'No pending payments found for this driver' ], 400);
        $payments->status_payment='verified';

        foreach ($payments as $payment)
            {
                $payment->status_payment = 'verified';
                $payment->save();
            }
        return response()->json(['message' => 'Payments confirmed successfully.'], 200);

    }
        public function setSpecialDiscount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'discount_date' => 'required|date|after_or_equal:today',
            'discount_percent' => 'required|numeric|min:0|max:1',
        ]);

        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $exists = SpecialDiscount::where('discount_date', $request->discount_date)->first();

        if ($exists)
            $exists->update(['discount_percent' => $request->discount_percent]);
        else
            SpecialDiscount::create([
                'discount_date' => $request->discount_date,
                'discount_percent' => $request->discount_percent
            ]);

        return response()->json(['message' => 'Special discount saved successfully ✔'], 200);
    }
}
