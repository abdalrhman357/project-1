<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\SpecialDiscount;
use App\Services\FirebaseService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Contracts\Providers\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // This is an internal function to make an invoice

    public function createInvoice($order)
    {

        $order_id = $order->id;
        $total_price = $order->order_total_price;
        $user = auth()->user();

        $fullName = $user->first_name . ' ' . $user->last_name;
        $order_items = OrderItem::where('item_order_id', $order_id)->get();

        $dishes = [];
        $i = 0;

        $dish_total_price = 0;
        foreach ($order_items as $item) {
            $quantity = $item->item_quantity;
            $dish_total_price = $item->item_total_price;
            $price = $item->item_current_price;
            $dish = Dish::find($item->item_dish_id);
            $dish_name = $dish->dish_name;
            $dish_description = $dish->dish_description;
            $dishes[] = [
                'dish ' . (++$i) => [
                    'id' => $dish->id,
                    'dish_name' => $dish_name,
                    'dish_photo' => $dish->dish_photo,
                    'dish_description' => $dish_description,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total_price' => $dish_total_price,
                ],
            ];
        }
        $invoice = [
            'order_number' => $order_id,
            'full_name' => $fullName,
            'order_items' => $dishes,
            'total_order_price' => $total_price,
            'location_for_delivering' => $order->location_for_delivering,
            'payment_status' => $order->payment_status,
            'given_points' => ($total_price / 25),
            'order_final_price_after_discount' => $order->order_final_price_after_discount,
            'discount_value' => $total_price - $order->order_final_price_after_discount
        ];
        return $invoice;
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*


    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
public function calculateOrderItems(Request $request)
{

            $validator = Validator::make($request->all(), [
            'dishes' => 'required|array',
            'dishes.*.id' => 'required|integer|exists:dishes,id',
            'dishes.*.quantity' => 'required|integer|min:1',
            'location_for_delivering' => 'nullable|string',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

    // Convert array of dishes to a collection
    $dishesIds = collect($request->dishes)->pluck('id');
    // Get dishes from database
    $dishes = Dish::whereIn('id', $dishesIds)->get()->keyBy('id');

    $totalPrice = 0;
    $orderItems = [];
    $i = 1;

    foreach ($request->dishes as $dishData) {
        $dish = $dishes[$dishData['id']];
        $quantity = $dishData['quantity'];
        $price = $dish->dish_price;
        $itemTotalPrice = $price * $quantity;
        $totalPrice += $itemTotalPrice;

        $orderItems['dish_' . $i] = [
            'item_quantity' => $quantity,
            'item_current_price' => $price,
            'item_total_price' => $itemTotalPrice,
            'item_dish_id' => $dish->id
        ];
        $i++;
    }
    $specialDiscount = SpecialDiscount::where('discount_date', now()->toDateString())->first();
    if ($specialDiscount){
        $discount = $totalPrice * $specialDiscount->discount_percent;
    }
    elseif ($totalPrice > 100)
        $discount = $totalPrice * 0.05;
    else
        $discount = 0;

    $finalPriceAfterDiscount = $totalPrice - $discount;

    $result = [
        'dishes' => $orderItems,
        'total_order_price' => $totalPrice,
        'order_final_price_after_discount' => $finalPriceAfterDiscount,
        'discount_value' => $totalPrice-$finalPriceAfterDiscount
    ];

    return $result;
}
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
    // token is required here!
    // The parameters that are required to be assigned: JSON: array(dishes):{id, quantity}

    public function processingOrderItems(array $dishes, $order_id)
{
    $i = 1;
    $dishesNotAvailable = [];

    foreach ($dishes as $dishData) {
        $dish = Dish::find($dishData['item_dish_id']);
        $quantity = $dishData['item_quantity'];

        if ($dish->dish_quantity < $quantity) {
            $dishesNotAvailable[] = [
                'dish_name' => $dish->dish_name,
                'dish_id' => $dish->id,
                'available_quantity' => $dish->dish_quantity,
                'requested_quantity' => $quantity
            ];
        }
    }

    if (!empty($dishesNotAvailable)) {
        return $dishesNotAvailable;
    }

    foreach ($dishes as $dishData) {
        $dish = Dish::find($dishData['item_dish_id']);
        OrderItem::create([
            'item_order_id' => $order_id,
            'item_dish_id' => $dish->id,
            'item_quantity' => $dishData['item_quantity'],
            'item_current_price' => $dishData['item_current_price'],
            'item_total_price' => $dishData['item_total_price']
        ]);

        $dish->dish_quantity -= $dishData['item_quantity'];
        $dish->sell_times += $dishData['item_quantity'];
        $dish->save();
    }

    return true;
}

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
    public function createOrder(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'itIsAnElectronicPyment' => 'required|in:0,1',
            'location_for_delivering' => 'string'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        DB::beginTransaction(); // Ensure that all operations are done on the database, otherwise throw an exceprion
        try {
            $paymentStatus =null;
            $newRequest = new Request(
                [
                    'dishes' => $request->dishes
                ]);
            $response = $this->calculateOrderItems($newRequest);
            if($response instanceof \Illuminate\Http\JsonResponse)
                    return $response;

            $orderItems = $response;

            if($request->itIsAnElectronicPyment==1)
                {
                    $userWallet = auth()->user()->wallet;

                    if(!$userWallet)
                        return response()->json(['message'=>'Please create a wallet account first.'], 400);

                    if($userWallet->customer_account_balance < $orderItems['order_final_price_after_discount'])
                        return response(['message' => 'You do not have enough balance to complete the transaction'], 400);

                    $userWallet->customer_account_balance = $userWallet->customer_account_balance - $orderItems['order_final_price_after_discount'];
                    $userWallet->save();
                    $paymentStatus='paid' ;
                }

            if($request->itIsAnElectronicPyment==0)
                $paymentStatus = 'cash' ;

            $newOrder = Order::create([
                'order_customer_id' => auth()->id(),
                'payment_status' => $paymentStatus,
                'order_total_price' => $orderItems['total_order_price'],
                'location_for_delivering' => $request->location_for_delivering,
                'order_final_price_after_discount' => $orderItems['order_final_price_after_discount']
            ]);
            $newOrder->save();
            $dishesNotAvailable = $this->processingOrderItems($orderItems['dishes'], $newOrder->id);
            if ($dishesNotAvailable !==true)
                {
                    DB::rollBack();
                    return response()->json([
                        'error' => 'One or more dishes are not available in the requested quantity.',
                        'unavailable_dishes' => $dishesNotAvailable
                            ], 400);
                }
            $pointsControllerObject = new PointsController();
            $pointsControllerObject->givePoints($newOrder->id);
            DB::commit();
                    if (auth()->user()->FSM_Token && $paymentStatus==='paid')
                        {
                            $firebase = new FirebaseService();
                            $firebase->sendNotification(
                            auth()->user()->FSM_Token,
                            'Balance Deducted',
                            'An amount of $' . $orderItems['order_final_price_after_discount'] . ' has been deducted from your wallet.',
                            [
                                'type' => 'wallet_deduction',
                                'amount' => $orderItems['order_final_price_after_discount']
                            ]
                        );
                        }
            $invoice = $this->createInvoice($newOrder);
            return response()->json([
                'invoic' => $invoice
            ], 201);
        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json([
                'error' => 'Failed!, there is an exception has occured.',
                'message' => $exception->getMessage(),
                'trace' => $exception->getTrace()
            ], 500);
        }
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    /*token is required here.. and (table number ,
    and value is 0 or 1, where 0 means the customer
    has reserved but not ordered,
    and 1 means the customer has reserved and ordered).*/

    public function orderAfterReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|integer|min:1|exists:reservations,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $userWallet = auth()->user()->wallet;
        $reservation = Reservation::where('id', $request->reservation_id)->first();

        if ($reservation->order) //التأكد ان الحجز لا يحوي طلب مسبق
            return response()->json([
                'message' => 'The reservation has a prior order'
            ], 400);

        if ((auth()->id() != $reservation->customer->id))// هذا الشرط لكي اتحقق من ان الزبون هو صاحب الحجز
            return response()->json([
                'message' => 'the customer does not have this reservation'
            ], 403);

            DB::beginTransaction();
            try
            {
                $newRequest = new Request(
                    [
                    'dishes' => $request->dishes
                    ]);
                    $response = $this->calculateOrderItems($newRequest);

                    if ($response instanceof \Illuminate\Http\JsonResponse) {
                        return $response;
                        }

                    $orderItems = $response;

                if($userWallet->customer_account_balance<($orderItems['order_final_price_after_discount']))
                    return response(['message' => 'You do not have enough balance to complete the transaction'], 400);

                $userWallet->customer_account_balance = $userWallet->customer_account_balance - ($orderItems['order_final_price_after_discount']);
                $userWallet->save();

                $newOrder = Order::create([
                'order_customer_id' => auth()->id(),
                'payment_status' => 'paid',
                'order_total_price' => $orderItems['total_order_price'],
                'order_final_price_after_discount' => $orderItems['order_final_price_after_discount'],
                'order_status' => 'internal'
                ]);
                $newOrder->save();

                $reservation->order_id = $newOrder->id;
                $reservation->save();

                $dishesNotAvailable = $this->processingOrderItems($orderItems['dishes'], $newOrder->id);
                if ($dishesNotAvailable !==true)
                {
                    DB::rollBack();
                    return response()->json([
                        'error' => 'One or more dishes are not available in the requested quantity.',
                        'unavailable_dishes' => $dishesNotAvailable
                            ], 400);
                }

                $pointsControllerObject = new PointsController();
                $pointsControllerObject->givePoints($newOrder->id);

                DB::commit();

                $user = auth()->user();
                if ($user->FSM_Token) {
                    $firebase = new FirebaseService();
                    $firebase->sendNotification(
                        $user->FSM_Token,
                        'Reservation and Order Confirmed',
                        '$'.($orderItems['order_final_price_after_discount']) . ' has been deducted from your wallet.',
                        [
                            'type' => 'reservation_order',
                            'reservation_id' => $reservation->id,
                            'table_id' => $reservation->table_id,
                            'amount_deducted' => $orderItems['order_final_price_after_discount']
                            ]
                    );
                }
                $invoice = $this->createInvoice($newOrder);
                return response()->json([
                'message' => 'The reservation and order have been completed and an amount of '. ($invoice['total_order_price'] + 5). '  has been deducted from the wallet.',
                'table number' => $reservation->table_id,
                'reservation number' => $reservation->id,
                'order invoice' => $invoice,
            ], 201);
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

    public function getAllOrdersOfCustomer()
    {
        $user = auth()->user();
        $orders = Order::where('order_customer_id', $user->id)->get();
        $allOrders = [];
        $i = 0;
        foreach ($orders as $order)
            $allOrders[] = [
                'order ' . (++$i) . ': ' => $this->createInvoice($order)
            ];

        if (!$allOrders)
            return response()->json([
                'message' => 'There are no orders to be displayed.'
            ], 404);

        return response()->json($allOrders, 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    public function cancelOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $order = Order::findOrFail($request->order_id);

        if ($order->order_status == 'on_delivering' || $order->order_status == 'received')
            return response()->json([
                'message' => 'Sorry, it is too late to cancel this order.'
            ], 403);

        if($order->order_status == 'internal')
            {
            $reservation=$order->reservation;
            if (Carbon::parse($reservation->reservation_date . ' ' . $reservation->begin_hour . ' ' . $reservation->period_shift)->diffInHours((Carbon::now())) < 1)
                return response()->json(['messag' => 'The order cannot be canceled'], 403);
            }

        foreach($order->order_items as $odred_item)
            {
                $dish=Dish::find($odred_item->item_dish_id);
                if(!$dish)
                    continue;
                $dish->dish_quantity = $dish->dish_quantity + $odred_item->item_quantity;
                $dish->save();
            }

        $user = auth()->user();
        if ($order->payment_status === 'paid')
            {
                $userWallet = auth()->user()->wallet;
                if(!$userWallet)
                    return response()->json(['message'=>'Please create a wallet account first.'], 400);
                $userWallet->customer_account_balance = $userWallet->customer_account_balance + $order->order_final_price_after_discount;
                $userWallet->save();
                if($user->FSM_Token){
                $firebase = new FirebaseService();
                $firebase->sendNotification(
                $user->FSM_Token,
                'Order Cancellation Successful',
                'Your order has been canceled and $' . $order->order_final_price_after_discount . ' has been refunded to your wallet.',
                [
                    'type' => 'order_canceled',
                    'order_id' => $order->id,
                    'refund_amount' => $order->order_final_price_after_discount
                ]
            );
        }
    }
    $order->delete();

        return response()->json([
            'message' => 'Order canceled succussfully ✔.'
        ], 200);

    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    public function editOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id',
            'dishes' => 'required|array',
            'dishes.*.id' => 'required|integer|exists:dishes,id',
            'dishes.*.quantity' => 'required|integer|min:1',
            'location_for_delivering' => 'nullable|string'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        $order = Order::findorfail($request->order_id);

        if ($order->order_status == 'on_delivering' || $order->order_status == 'received')
            return response()->json([
                'message' => 'Sorry, it is too late to edit this order.'
            ], 403);

        if ($order->order_status === 'internal')
            {
                $reservation = $order->reservation;
                if(!$reservation)
                {
                    $order->delete();
                    return response()->json(['message' => 'Reservation not found'], 404);
                }
            if (Carbon::parse($reservation->reservation_date . ' ' . $reservation->begin_hour . ' ' . $reservation->period_shift)->diffInHours((Carbon::now())) < 1)
                return response()->json(['messag' => 'The order cannot be modified'], 403);
            }
            DB::beginTransaction(); // Ensure that all operations are done on the database, otherwise throw an exceprion
            try {
                $newRequest = new Request(
                    [
                        'dishes' => $request->dishes
                    ]);

                $response = $this->calculateOrderItems($newRequest);

                if($response instanceof \Illuminate\Http\JsonResponse)
                    return $response;

                $orderItems = $response;


                if($order->payment_status == 'paid')
                    {

                    $userWallet = auth()->user()->wallet;
                    if(!$userWallet)
                    return response()->json(['message'=>'Please create a wallet account first.'], 400);

                    if(($userWallet->customer_account_balance) + $order->order_final_price_after_discount < $orderItems['order_final_price_after_discount'])
                        return response(['message' => 'You do not have enough balance to complete the transaction'], 400);

                    $userWallet->customer_account_balance = $userWallet->customer_account_balance + $order->order_final_price_after_discount ;
                    $userWallet->customer_account_balance = $userWallet->customer_account_balance - $orderItems['order_final_price_after_discount'];
                    $userWallet->save();
                    }
                foreach($order->order_items as $odred_item)
                    {
                        $dish=Dish::find($odred_item->item_dish_id);
                        if(!$dish)
                            continue;
                        $dish->dish_quantity = $dish->dish_quantity + $odred_item->item_quantity;
                        $dish->save();
                    }
                $order->order_items()->delete();
                $order->save();

            $dishesNotAvailable = $this->processingOrderItems($orderItems['dishes'], $order->id);
            if ($dishesNotAvailable !== true)
                {
                    DB::rollBack();
                    return response()->json([
                        'error' => 'One or more dishes are not available in the requested quantity.',
                        'unavailable_dishes' => $dishesNotAvailable
                            ], 400);
                }

                $order->update([
                    'order_total_price' => $orderItems['total_order_price'],
                    'order_final_price_after_discount' => $orderItems['order_final_price_after_discount']
                ]);
                $points=$order->points;
                if(!$points)
                    {
                        $pointsControllerObject = new PointsController();
                        $pointsControllerObject->givePoints($order->id);
                    }
                else
                {
                    $points->points_balance = $order->order_final_price_after_discount / 25;
                    $points->save();
                }
                DB::commit();
                $user = auth()->user();
                if ($user->FSM_Token && $order->payment_status === 'paid') {
                    $firebase = new FirebaseService();
                    $firebase->sendNotification(
                        $user->FSM_Token,
                        'Order Updated',
                        'Your updated order has been confirmed. Amount deducted: $' . $orderItems['order_final_price_after_discount'],
                        [
                            'type' => 'order_updated',
                            'order_id' => $order->id,
                            'amount_deducted' => $order->order_final_price_after_discount
                        ]
                    );
                }
            $invoice = $this->createInvoice($order);
            return response()->json($invoice, 200);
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

    // The parameters that are required to be assigned: order_id, customer_rate

    public function makeRate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:orders,id', // array
            'customer_rate' => 'required|min:1|max:10'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $order = Order::find($request->order_id);
        $orderItems = OrderItem::where('item_order_id', $order->id)->get();
        $dishesIds = [];
        foreach ($orderItems as $item)
            $dishesIds[] = $item->item_dish_id;

        foreach ($dishesIds as $dishId) {
            $ratedDish = Dish::find($dishId);
            $ratedDish->dish_rate = (($ratedDish->dish_rate * $ratedDish->rate_times) + ($request->customer_rate)) / ($ratedDish->rate_times + 1);
            $ratedDish->rate_times += 1;
            $ratedDish->save();
        }

        return response()->json([
            'message' => 'Succeeded ✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

}
