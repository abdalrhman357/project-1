<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Point;
use App\Models\User;
use App\Models\Wallet;

class PointsController extends Controller
{
    // Internal function
    public function givePoints($orderId)
    {
        $order = Order::find($orderId);

        $pointsToAdd = $order->order_total_price / 25;

        Point::create([
            'customer_id' => $order->order_customer_id,
            'order_id' => $order->id,
            'points_balance' => $pointsToAdd
        ]);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewCustomerPointsRecord()
    {
        $pointsRecords = Point::where('customer_id', auth()->id())->get();
        if ($pointsRecords->isEmpty())
            return response()->json([
                'message' => 'Customer doesn\'t have any point register yet.'
            ], 404);

        $customer = null;
        $order = null;
        $orderItems = null;
        $recordsArray = [];
        $orderItemsArray = [];
        foreach ($pointsRecords as $record) {
            $customer = User::find($record->customer_id);
            $order = Order::find($record->order_id);
            $orderItems = OrderItem::where('item_order_id', $order->id)->get();

            $orderItemsArray = [];
            foreach ($orderItems as $item)
                $orderItemsArray[] = [
                    'dish_name' => (Dish::find($item->item_dish_id))->dish_name,
                    'quatity' => $item->item_quantity
                ];

            $recordsArray[] = [
                'record_id' => $record->id,
                'earned_points' => $record->points_balance,
                'customer_id' => $customer->id,
                'customer_name' => $customer->first_name . ' ' . $customer->last_name,
                'customer_email' => $customer->email,
                'order_id' => $order->id,
                'order_details' => $orderItemsArray,
                'order_type' => ($order->order_status == 'internal') ? 'Internal' : 'Delivery',
                'order_total_price' => $order->order_total_price,
            ];
        }

        return response()->json([
            'message' => 'Succeeded ✔.',
            'points_records' => $recordsArray
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewCustomerPointsBalance()
    {
        return response()->json([
            'message' => 'Succeeded ✔.',
            'customer_points_balance' => Point::where('customer_id', auth()->id())->sum('points_balance')
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function convertCustomerPointsIntoWallet()
    {
        $customerPointsBalance = Point::where('customer_id', auth()->id())->sum('points_balance');
        if ($customerPointsBalance == 0)
            return response()->json([
                'message' => 'Customer does\'t have a any points!.'
            ], 403);

        $customerWalletAccount = Wallet::where('customer_id', auth()->id())->first();
        if (is_null($customerWalletAccount))
            return response()->json([
                'message' => 'Customer does\'t have a wallet account!, let him/her make a one first.'
            ], 404);

        $customerWalletAccount->customer_account_balance += $customerPointsBalance;
        $customerWalletAccount->save();

        $customerPointsRegisters = Point::where('customer_id', auth()->id())->get();
        foreach ($customerPointsRegisters as $register)
            $register->delete();

        return response()->json([
            'message' => 'Conversion from points to wallet balance was done succussfully ✔.'
        ], 200);
    }

}
