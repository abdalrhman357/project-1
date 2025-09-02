<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deliveries_movements;
use App\Models\DriverPayment;
use App\Models\Order;
use App\Models\User;
use App\Services\FirebaseService;
use Exception;
//use Hash;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator ;
use Illuminate\Support\Str;
//use Validator;

class DeliveryDriverController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function getDeliveringOrdersForDeliveryDriver()
    {
        $availableOrders = Order::where('order_status', 'to_be_delivered')->get();

        if (!$availableOrders)
            return response()->json([
                'message' => 'There are no orders for delivering.'
            ], 404);

        return response()->json([
            'message' => 'The next orders are required for delivering:',
            'orders' => $availableOrders
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: order_id

    public function takeOrderForDelivering(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => ' required|integer|exists:orders,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $order_to_be_delivered = Order::find($request->order_id);

        if ($order_to_be_delivered->order_status != 'to_be_delivered')
            return response()->json([
                'message' => 'Error! look at order_status!'
            ], 400);

        DB::beginTransaction();
        try{
        $order_to_be_delivered->order_status = 'on_delivering';
        $order_to_be_delivered->order_ensuring_barcode = Str::random(10);
        $order_to_be_delivered->order_driver_id = auth()->id();
        $order_to_be_delivered->save();

        Deliveries_movements::create([
            'order_id' => $order_to_be_delivered->id,
            'delivery_driver_id' => auth()->id(),
            'location' => $order_to_be_delivered->location_for_delivering,
            'taking_time' => now()
        ]);
        DB::commit();

        $user = $order_to_be_delivered->customer;
        if ( $user->FSM_Token) {
            $firebase = new FirebaseService();
            $firebase->sendNotification(
                $user->FSM_Token,
                'Your Order Is On The Way',
                'Your order is now out for delivery. Get ready!',
                [
                    'type' => 'order_on_delivering',
                    'order_id' => $order_to_be_delivered->id
                ]
            );
        }

        return response()->json([
            'message' => 'Order taken succussfully to delivering...',
            'order' => $order_to_be_delivered,
            'payment_status' => $order_to_be_delivered->payment_status
        ], 200);
    }
    catch (Exception $exception) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Failed!, there is an exception has occured.',
                    'message' => $exception->getMessage(),
                    'trace' => $exception->getTrace()
                ], 500);
            }
}
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: order_id

    public function viewEnsuringBarcodeOfOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        return response()->json([
            'message' => 'Succeeded ✔.',
            'barcode' => (Order::find($request->order_id))->order_ensuring_barcode
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: order_id, ensuring_barcode

    public function ensureReceivingOrderToCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id',
            'ensuring_barcode' => 'required|string'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $order_to_ensure_receiving = Order::find($request->order_id);

        if ($order_to_ensure_receiving->order_ensuring_barcode == null)
            return response()->json([
                'message' => 'Error! Order either has not been taken yet, or it\'s already been received.'
            ], 403);

        if ($order_to_ensure_receiving->order_ensuring_barcode != $request->ensuring_barcode)
            return response()->json([
                'message' => 'Error! No matching!'
            ], 403);

        DB::beginTransaction();
        try{
            $order_to_ensure_receiving->order_status = 'received';
            $order_to_ensure_receiving->order_ensuring_barcode = null;
            $order_to_ensure_receiving->save();

            $deliveryMovementRecord = Deliveries_movements::where('order_id', $request->order_id)->first();
            $deliveryMovementRecord->receiving_time = now();
            $deliveryMovementRecord->save();

            if($order_to_ensure_receiving->payment_status == 'cash')
                {
                    DriverPayment::create([
                        'delivery_driver_id' => $deliveryMovementRecord->delivery_driver_id,
                        'order_id' => $order_to_ensure_receiving->id,
                        'amount' => $order_to_ensure_receiving->order_final_price_after_discount
                        ]);
                }
            DB::commit();
            $customer = $order_to_ensure_receiving->customer;
            if ($customer && $customer->FSM_Token) {
                $firebase = new FirebaseService();
                $firebase->sendNotification(
            $customer->FSM_Token,
            'Order Delivered',
            'Your order has been successfully delivered.',
            [
                'type' => 'order_delivered',
                'order_id' => $order_to_ensure_receiving->id
            ]
        );
    }
        $firebase = new FirebaseService();
        if ($order_to_ensure_receiving->payment_status == 'cash') {
            $driver = auth()->user();
            if ($driver && $driver->FSM_Token) {
                $firebase->sendNotification(
            $driver->FSM_Token,
            'Cash Collection Reminder',
            'You have a pending amount of $' . $order_to_ensure_receiving->order_final_price_after_discount . ' to deliver. Please submit it to the cashier.',
            [
                    'type' => 'cash_due',
                    'order_id' => $order_to_ensure_receiving->id,
                    'amount_due' => $order_to_ensure_receiving->order_final_price_after_discount
                ]
            );
        }
    }

            return response()->json([
                'message' => 'Succeeded! Order received succussfully to customer ✔.',
                'details' => 'Delivering mission took ' . (($deliveryMovementRecord->receiving_time)->diffInMinutes($deliveryMovementRecord->taking_time)) . ' minute.'
                ], 200);
            }
            catch (Exception $exception) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Failed!, there is an exception has occured.',
                    'message' => $exception->getMessage(),
                    'trace' => $exception->getTrace()
                ], 500);
            }

    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewTakenOrdersOfDeliveryDriver()
    {
        $deliveryTokenOrders = Deliveries_movements::where('delivery_driver_id', auth()->id())->get();
        $nonDoneOrders = [];
        foreach ($deliveryTokenOrders as $record) {
            $order = Order::find($record->order_id);
            if ($order->order_status == 'on_delivering')
                $nonDoneOrders[] = $order;
        }

        if (empty($nonDoneOrders))
            return response()->json([
                'message' => 'There are no taken orders for delivering.'
            ], 404);

        return response()->json([
            'message' => 'Your token orders are:',
            'orders_to_be_delivered' => $nonDoneOrders
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: first_name, last_name, email, password
    // Parameters that can be null: personal_photo

    public function addNewDeliveryDriver(Request $request)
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
        $newDeliveryDriver = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => $request->password,
            'personal_photo' => $photoPath,
            'role' => 'delivery',
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'Succeeded ✔, New delivery driver added succussfully into resturant system.',
            'new_delivery_driver' => $newDeliveryDriver
        ], 201);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: delivery_driver_id
    // Parameters that can be null: new_first_name, new_last_name, new_password, new_personal_photo

    public function editDeliveryDriverInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_driver_id' => 'required|integer|exists:users,id',
            'new_first_name' => 'nullable|string|between:2,30',
            'new_last_name' => 'nullable|string|between:2,30',
            'new_password' => 'nullable|string|min:8',
            'new_personal_photo' => 'nullable|image'
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $deliveryDriverToEdit = User::find($request->delivery_driver_id);
        if ($deliveryDriverToEdit->role != 'delivery')
            return response()->json([
                'message' => 'Failed! He/She is not a delivery driver, He/She is ' . $deliveryDriverToEdit->role
            ], 400);

        $deliveryDriverToEdit->first_name = $request->new_first_name ?? $deliveryDriverToEdit->first_name;
        $deliveryDriverToEdit->last_name = $request->new_last_name ?? $deliveryDriverToEdit->last_name;
        $deliveryDriverToEdit->password = Hash::make($request->new_password) ?? $deliveryDriverToEdit->password;
        if ($request->hasFile('new_personal_photo')) {
            $nameOfPhoto = $request->file('new_personal_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('new_personal_photo')->storeAs('folder_for_photos/users', $nameOfPhoto, 'public');
            $deliveryDriverToEdit->personal_photo = '/' . $pathOfPhoto;
        }
        $deliveryDriverToEdit->save();

        return response()->json([
            'message' => 'Delivery-Driver info has been updated successfuly ✔.',
            'new_delivery_driver_info' => $deliveryDriverToEdit
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Parameters that are required to be assigned: delivery_driver_id

    public function deleteDeliveryDriver(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_driver_id' => 'required|integer|exists:users,id'
        ]);
        if ($validator->fails())
            return response()->json(['errors' => $validator->errors()], 422);

        $deliveryDriverToDelete = User::find($request->delivery_driver_id);
        if ($deliveryDriverToDelete->role != 'delivery')
            return response()->json([
                'message' => 'Failed! He/She is not a delivery-driver, He/She is ' . $deliveryDriverToDelete->role
            ], 400);

        $deliveryDriverToDelete->delete();

        return response()->json([
            'message' => 'Delivery-Driver deleted successfuly ✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewAllDeliveryDrivers()
    {
        $delivery_drivers = User::where('role', 'delivery')->get();
        if ($delivery_drivers->isEmpty())
            return response()->json([
                'message' => 'There are no delivery drivers in resturant system to be displayed.',
            ], 404);

        return response()->json([
            'message' => 'Succeeded ✔',
            'delivery_drivers' => $delivery_drivers
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewAllDeliveriesMovements()
    {
        $deliveriesMovements = Deliveries_movements::all();
        if ($deliveriesMovements->isEmpty())
            return response()->json([
                'message' => 'There are no delivery-movements in resturant system yet.',
            ], 404);

        $order = null;
        $deliveryDriver = null;
        $customer = null;
        $missionTime = null;
        $deliveriesMovementsArray = [];
        foreach ($deliveriesMovements as $move) {
            $deliveryDriver = User::find($move->delivery_driver_id);
            $order = Order::find($move->order_id);
            $customer = User::find($order->order_customer_id);

            $deliveriesMovementsArray[] = [
                'movement_id' => $move->id,
                'delivery_driver_id' => $deliveryDriver->id,
                'delivery_driver_name' => $deliveryDriver->first_name . ' ' . $deliveryDriver->last_name,
                'delivery_driver_email' => $deliveryDriver->email,
                'location' => $move->location,
                'order_id' => $move->order_id,
                'customer_fullname' => $customer->first_name . ' ' . $customer->last_name,
                'customer_email' => $customer->email,
                'taking_time' => $move->taking_time,
                'receiving_time' => $move->receiving_time
            ];
        }

        return response()->json([
            'message' => 'Succeeded ✔',
            'deliveries_movements' => $deliveriesMovementsArray
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

}
