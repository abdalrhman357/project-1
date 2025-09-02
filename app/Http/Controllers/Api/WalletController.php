<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use Hash;
use Illuminate\Http\Request;
use Validator;

class WalletController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Creating a wallet for a customer
    // token is required here
    // The parameters that are required to be assigned: customer_email

    public function createWalletAccountForCustomer(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'customer_email' => 'required|email|exists:users,email'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $customer = User::where('email', $request->customer_email)->first();

        if ($customer->role != 'customer')
            return response()->json([
                'message' => 'This email can\'t be used because it\' already used for another role!.'
            ], 400);

        $doesCustomerHaveWalletAccount = Wallet::where('customer_id', $customer->id)->first();
        if ($doesCustomerHaveWalletAccount)
            return response()->json([
                'message' => 'Customer already has a wallet account.'
            ], 400);

        $wallet=Wallet::create([
            'customer_id' => $customer->id
        ]);

        return response()->json([
            'message' => 'A wallet account was created succussfully for customer:',
            'wallet_id' => $wallet->id,
            'customer_info' => $customer
        ], 201);

    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Charge a wallet account for a customer
    // token is required here
    // The parameters that are required to be assigned: customer_email, amount_to_charge

    public function chargeWalletAccountForCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_email' => 'required|email',
            'amount_to_charge' => 'required|numeric'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $customer = User::where('email', $request->customer_email)->first();
        if ((is_null($customer)) || ($customer->role != 'customer'))
            return response()->json([
                'message' => 'Customer not found!'
            ], 404);

        $customerWallet = Wallet::where('customer_id', $customer->id)->first();
        if (is_null($customerWallet))
            return response()->json([
                'message' => 'Customer doesn\'t have a wallet acount!, please create a one for him/her first.'
            ], 404);

        $customerWallet->customer_account_balance += $request->amount_to_charge;
        $customerWallet->save();

        return response()->json([
            'message' => $request->amount_to_charge . '$ has been charged succussfully into account: ' . $request->customer_email . '.',
            'new_customer_account_balance_is' => $customerWallet->customer_account_balance . '$.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Delete a wallet
    // token is required here
    // The parameters that are required to be assigned: wallet_id

    public function deleteWalletAccount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wallet_id' => 'required|integer|exists:wallets,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        Wallet::find($request->wallet_id)->delete();
        return response()->json([
            'message' => 'Wallet account has been deleted succussfully✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Returning all wallet accounts
    // Nothing is required here but token

    public function viewAllWalletAccounts(Request $request)
    {
        $walletAccounts = Wallet::all();
        if ($walletAccounts->isEmpty())
            return response()->json([
                'message' => 'There are no wallet accounts to be displayed.'
            ], 404);

        $customer = null;
        $walletAccountsArray = [];
        foreach ($walletAccounts as $account) {
            $customer = User::find($account->customer_id);
            $walletAccountsArray[] = [
                'wallet_account_id' => $account->id,
                'customer_id' => $customer->id,
                'customer_name' => $customer->first_name . ' ' . $customer->last_name,
                'customer_email' => $customer->email,
                'customer_account_balance' => $account->customer_account_balance
            ];
        }

        return response()->json([
            'message' => 'Succeeded ✔',
            'wallet_accounts' => $walletAccountsArray
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // search for a wallet account
    // token is required here
    // The parameters that are required to be assigned: firstname (It's not a condition to
    // be a correct first_name, it's enough to enter the first letter or a part of name)

    public function searchForWalletAccount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|min:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        // Getting all users with this assigned first_name
        $users = User::where('first_name', 'LIKE', '%' . $request->first_name . '%')->get();

        // Filtering out all customers from '$users'
        $customers = [];
        foreach ($users as $user)
            if ($user->role === 'customer')
                $customers[] = $user;

        if (empty($customers))
            return response()->json([
                'message' => 'There are no customer account in the entire resturant system with this info!'
            ], 404);

        // Getting all existed wallet accounts of customers
        $customersWalletAccounts = [];
        foreach ($customers as $customer) {
            $customerWalletAccount = Wallet::where('customer_id', $customer->id)->first();
            if ($customerWalletAccount)
                $customersWalletAccounts[] = $customerWalletAccount;
        }
        if (empty($customersWalletAccounts))
            return response()->json([
                'message' => 'No customer with this first_name has wallet account!.'
            ], 404);

        return response()->json([
            'customers_wallet_accounts' => $customersWalletAccounts
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Internal function
    // Check whether customer has a wallet account
    // The parameters that are required to be assigned: customer_id

    public function doesCustomerHaveWalletAccount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:users,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        if ((User::find($request->customer_id))->role != 'customer')
            return response()->json([
                'message' => 'This email can\'t be used because it\'s already used for another role!.'
            ], 400);

        $customerWalletAccount = Wallet::where('customer_id', $request->customer_id)->first();

        if (is_null($customerWalletAccount))
            return response()->json([
                'message' => 'Customer does\'t have a wallet account!.'
            ], 404);

        return response()->json([
            'message' => 'Customer has a wallet account ✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Internal function
    // Check whether customer has a wallet account
    // The parameters that are required to be assigned: $customer_id

    public function internal_doesCustomerHaveWalletAccount($customer_id)
    {
        return !(!(Wallet::where('customer_id', $customer_id)->first()));
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: order_id

    public function doElectronicPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $order = Order::find($request->order_id);
        if (is_null($order))
            return response()->json([
                'message' => 'Order not found!'
            ], 404);

        $customer = User::find($order->order_customer_id);
        if ($customer->role != 'customer')
            return response()->json([
                'message' => 'Customer not found!'
            ], 404);

        $customerWallet = Wallet::where('customer_id', $order->order_customer_id)->first();
        if (is_null($customerWallet))
            return response()->json([
                'message' => 'Customer doesn\'t have a wallet acount!, please make him/her create a one first.'
            ], 404);

        if ($customerWallet->customer_account_balance < $order->order_total_price)
            return response()->json([
                'message' => 'Failed!',
                'message_details' => 'Customer doesn\'t have requested balance in his/her wallet acount.'
            ], 403);

        $customerWallet->customer_account_balance -= $order->order_total_price;
        $customerWallet->save();

        $order->payment_status = 'paid';
        $order->save();

        return response()->json([
            'message' => 'Payment operation has been made succussfully ✔',
            'new_customer_account_balance_is' => $customerWallet->customer_account_balance . '$.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: first_name, last_name, email, password
    // The parameters that can be null: personal_photo

    public function addNewWalletEmployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|between:2,30',
            'last_name' => 'required|string|between:2,30',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'personal_photo' => 'nullable|image'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $photoPath = null;
        if ($request->hasFile('personal_photo')) {
            $nameOfPhoto = $request->file('personal_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
            $photoPath = '/' . $pathOfPhoto;
        }
        $newWalletEmployee = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => $request->password,
            'personal_photo' => $photoPath,
            'role' => 'wallet_employee',
            'email_verified_at' => now()
        ]);

        return response()->json([
            'message' => 'Succeeded ✔, New wallet-employee added succussfully into resturant system.',
            'new_wallet_employee' => $newWalletEmployee
        ], 201);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: wallet_employee_id
    // The parameters that can be null:  new_first_name, new_last_name, new_password, new_personal_photo

    public function editWalletEmployeeInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wallet_employee_id' => 'required|integer|exists:users,id',
            'new_first_name' => 'nullable|string|between:2,30',
            'new_last_name' => 'nullable|string|between:2,30',
            'new_password' => 'nullable|string|min:8',
            'new_personal_photo' => 'nullable|image'
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $walletEmployeeToEdit = User::find($request->wallet_employee_id);
        if ($walletEmployeeToEdit->role != 'wallet_employee')
            return response()->json([
                'message' => 'Failed! He/She is not a wallet-employee, He/She is ' . $walletEmployeeToEdit->role
            ], 400);

        $walletEmployeeToEdit->first_name = $request->new_first_name ?? $walletEmployeeToEdit->first_name;
        $walletEmployeeToEdit->last_name = $request->new_last_name ?? $walletEmployeeToEdit->last_name;
        $walletEmployeeToEdit->password = Hash::make($request->new_password) ?? $walletEmployeeToEdit->password;
        if ($request->hasFile('new_personal_photo')) {
            $nameOfPhoto = $request->file('new_personal_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('new_personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
            $walletEmployeeToEdit->personal_photo = '/' . $pathOfPhoto;
        }
        $walletEmployeeToEdit->save();

        return response()->json([
            'message' => 'Wallet-employee info has been updated successfuly ✔.',
            'new_wallet_employee_info' => $walletEmployeeToEdit
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: wallet_employee_id

    public function deleteWalletEmployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wallet_employee_id' => 'required|integer|exists:users,id'
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $walletEmployeeToDelete = User::find($request->wallet_employee_id);
        if ($walletEmployeeToDelete->role != 'wallet_employee')
            return response()->json([
                'message' => 'Failed! He/She is not a wallet-employee, He/She is ' . $walletEmployeeToDelete->role
            ], 400);

        $walletEmployeeToDelete->delete();
        return response()->json([
            'message' => 'Wallet-employee deleted successfuly ✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
    public function viewAllWalletEmployee()
    {
        $wallet_employees = User::where('role', 'wallet_employee')->get();
        if ($wallet_employees->isEmpty())
            return response()->json([
                'message' => 'There are no wallet employees in resturant system to be displayed.',
            ], 404);

        return response()->json([
            'message' => 'Succeeded ✔️',
            'wallet_employees' => $wallet_employees
        ], 200);
    }

}
