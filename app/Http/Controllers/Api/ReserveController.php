<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Full_reservations;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;



class ReserveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // input : reservation_time , reservation date , duration

    public function reserveTable(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'begin_hour' => 'required|integer|between:1,12',
            'time_period' => 'required|integer|in:1,2,3 ',
            'period_shift' => 'required|string|in:AM,PM',
            'reservation_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . Carbon::today()->addWeek()->toDateString() // هي مكتبة للتعامل مع الاوقات و التاريخ  Carbon
            ],//التحقق السابق تم باستخدام مصفوفة من القواعد و هو جيد في حال استخدام توابع ضمن التحقق
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $userWallet = auth()->user()->wallet;
        if(!$userWallet)
            return response()->json(['message'=>'Please create a wallet account first.'], 400);

        if($userWallet->customer_account_balance<5)
            return response()->json(['message' => 'you do not have enough credit to book'], 400);

        $coordinatedTime = Carbon::createFromFormat('Y-m-d', $request->reservation_date)->toDateString();// Year-Month-day حولت التاريخ المدخل الى صيغة
        $realTime = (Integer) (Carbon::now()->format('h:i A'));
        if ($coordinatedTime == now()->toDateString())
            if (
                (($request->begin_hour < $realTime) && (now()->format('A') == $request->period_shift)) ||
                (($request->period_shift == 'AM') && (now()->format('A') == 'PM'))
            )
                return response()->json([
                    'message' => 'You cannot choose a past time for same day booking..'
                ], 422);
        $fullReservation = Full_reservations::where('reservation_date', $request->reservation_date)
            ->where('status', 'approved')
            ->first();

        if ($fullReservation) {
            return response()->json(['message' => 'The restaurant is fully reserved for a private event on this date.'], 409);
        }
        //AM OR PM تعيد هل الان  now()->format('A') الدالة

        $reservations = Reservation::where('reservation_date', $request->reservation_date)->where('period_shift', $request->period_shift)->get();
        $conflictingTableIds = [];// هذا المتغير سيحوي جميع ارقام الطاولات التي تتعارض مع الوقت
        if ($reservations) { // فارغ يعني مافي ولا طاولة محجوزة بالوقت المرسل يعني كل الطاولات متاحة بهاد الوقت لهيك مابيدخل لهون $reservations اذا كان ال
            $startTime = $request->begin_hour;
            $endTime = $startTime + $request->time_period;
            $conflictingTable = [];
            foreach ($reservations as $reservation) {
                $start_time = $reservation->begin_hour;
                $end_time = $reservation->begin_hour + $reservation->time_period;
                if (($startTime < $end_time) && ($endTime > $start_time))
                    $conflictingTable[] = $reservation;
            }
            $conflictingTableIds = collect($conflictingTable)->pluck('table_id')->toArray();//جميع الطاولات المتضاربة مع الفترة المطلوب و تضعهم في مصفوفة id تجلب
        }
        $allTables = Table::all();
        $availableTables = $allTables->whereNotIn('id', $conflictingTableIds);//To bring all items except those that have the $conflictingTableIds
        if ($availableTables->isEmpty()) // هي متل الفرق بالمجموعات بالجبر  اخدناها بالداتا عملي WhereNotIn  ملاحظة
            return response()->json(['message' => 'there is no table available at this time'], 409);// الاستجابة 409 تعني ان هنالك تعارض في البيانات

        $selectedTable = $availableTables->first();
        $newReservation = Reservation::create([
            'table_id' => $selectedTable->id,
            'customer_id' => auth()->id(),
            'begin_hour' => $startTime,
            'time_period' => $request->time_period,
            'period_shift' => $request->period_shift,
            'reservation_date' => $request->reservation_date
        ]);

        $userWallet->customer_account_balance -= 5;
        $userWallet->save();

        $user = auth()->user();
        if ($user->FSM_Token) {
            $firebase = new FirebaseService();
            $firebase->sendNotification(
                $user->FSM_Token,
                'Reservation Done',
                'Your reservation has been made and $ 5 has been refunded to your wallet.',
                [
                    'type' => 'normal_reservation_canceled',
                    'refunded_amount' => '5'
                ]
            );
        }
        return response()->json([
            'message' => 'reservation sucecessful',
            'reservation_id' => $newReservation->id,
            'table_id' => $selectedTable->id,
            'customer_id' => auth()->id(),
            'begin_hour' => $startTime,
            'time_period' => $request->time_period,
            'period_shift' => $request->period_shift,
            'reservation_date' => $request->reservation_date,
        ], 201);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // input: begin_hour, time_period, period_shift, reservation_date
    // تعديل الحجز العادي

    public function updateNormalReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'begin_hour' => 'required|integer|between:1,12',
            'time_period' => 'required|integer|in:1,2,3',
            'period_shift' => 'required|string|in:AM,PM',
            'reservation_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . Carbon::today()->addWeek()->toDateString()
            ],
            'reservationId' => 'required|integer|exists:reservations,id',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        //للتأكد ان الحجز ملك للمستخدم
        $reservation = Reservation::find($request->reservationId);

        if ($reservation->customer_id != auth()->user()->id)
            return response()->json([
                'message' => 'Customer is trying to edit a reservation that he doesn\'t have!
        (The reservation isn\'t for this customer).'
            ], 403);

        // منع التعديل اذا كان باقي اقل من يوم
        $reservationDate = Carbon::createFromFormat('Y-m-d', $reservation->reservation_date);
        if ($reservationDate->diffInDays(Carbon::now()) < 1)
            return response()->json(['message' => 'Reservation can only be updated at least 1 days in advance.'], 422);

        // التحقق من التوافر بنفس آلية الحجز
        $reservations = Reservation::where('reservation_date', $request->reservation_date)
            ->where('period_shift', $request->period_shift)
            ->where('id', '!=', $reservation->id) // استبعاد الحجز الحالي من التحقق
            ->get();

        $startTime = $request->begin_hour;
        $endTime = $startTime + $request->time_period;

        $conflictingTableIds = [];
        foreach ($reservations as $res) {
            $start_time = $res->begin_hour;
            $end_time = $res->begin_hour + $res->time_period;
            if (($startTime < $end_time) && ($endTime > $start_time))
                $conflictingTableIds[] = $res->table_id;
        }

        $allTables = Table::all();
        $availableTables = $allTables->whereNotIn('id', $conflictingTableIds);

        if ($availableTables->isEmpty())
            return response()->json(['message' => 'No available tables at the selected time.'], 409);

        $selectedTable = $availableTables->first();
        $fullReservation = Full_reservations::where('reservation_date', $request->reservation_date)
            ->where('status', 'approved')
            ->first();

        if ($fullReservation)
            return response()->json(['message' => 'The restaurant is fully reserved for a private event on this date.'], 409);

        // التعديل الفعلي
        $reservation->update([
            'table_id' => $selectedTable->id,
            'begin_hour' => $startTime,
            'time_period' => $request->time_period,
            'period_shift' => $request->period_shift,
            'reservation_date' => $request->reservation_date,
        ]);

        return response()->json([
            'message' => 'Reservation updated successfully.',
            'reservation_id' => $reservation->id,
            'table_id' => $selectedTable->id,
            'customer_id' => auth()->id(),
            'begin_hour' => $startTime,
            'time_period' => $request->time_period,
            'period_shift' => $request->period_shift,
            'reservation_date' => $request->reservation_date,
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // حذف الحجز العادي (دالة خاصة بالعميل)
    // Parameters that are required to be assigned here: reservationId

    public function cancelNormalReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservationId' => 'required|exists:reservations,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $reservation = Reservation::where('id', $request->reservationId)
            ->where('customer_id', auth()->user()->id)
            ->first();

        if (is_null($reservation))
            return response()->json([
                'message' => 'Reservation not found.'
            ], 404);

        // منع العميل من إلغاء حجوزات سابقة
        if (Carbon::parse($reservation->reservation_date)->isPast())
            return response()->json([
                'message' => 'Cannot cancel past reservations!'
            ], 403);
        $order = Order::find($reservation->order_id);
        $userWallet = auth()->user()->wallet;
        if(!$userWallet)
            return response()->json('Please create a wallet account first to receive the refund.');
        $order_id=null;
        $refundedAmount = 5;
        if($order)
            {
                $order_id = $order->id;
                foreach($order->order_items as $odred_item)
                    {
                    $dish=Dish::find($odred_item->item_dish_id);
                    if(!$dish)
                    continue;
                    $dish->dish_quantity = $dish->dish_quantity + $odred_item->item_quantity;
                    $dish->save();
                    }
                    $refundedAmount +=$order->order_final_price_after_discount;
                    $order->delete();
            }
        $userWallet->customer_account_balance += $refundedAmount;
        $userWallet->save();

            $user = auth()->user();
        if ($user && $user->FSM_Token) {
            $firebase = new FirebaseService();
            $firebase->sendNotification(
                $user->FSM_Token,
                'Reservation Canceled',
                'Your reservation has been canceled and $' . $refundedAmount . ' has been refunded to your wallet.',
                [
                    'type' => 'normal_reservation_canceled',
                    'order_id' => $order_id,
                    'refunded_amount' => $refundedAmount
                ]
            );
        }
        $reservation->delete();
        return response()->json([
            'message' => 'Reservation canceled successfully.'
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // عرض كل الحجوزات الخاصة بعميل معين (دالة خاصة بالعميل)
    // Nothing is required here but token

    public function viewCustomerNormalReservations()
    {
        $reservations = Reservation::where('customer_id', auth()->id())->get();

        if ($reservations->isEmpty()) {
            return response()->json([
                'message' => 'No reservation made yet.'
            ], 404);
        }

        $reservsArray = [];
        $customer = auth()->user();

        foreach ($reservations as $res) {
            $order = Order::find($res->order_id);

            if ($order) {
                $orderItems = OrderItem::where('item_order_id', $order->id)->get();

                $orderItemsArray = [];
                foreach ($orderItems as $item) {
                    $dish = Dish::find($item->item_dish_id);
                    $orderItemsArray[] = [
                        'dish_name' => $dish ? $dish->dish_name : 'Unknown Dish',
                        'quantity' => $item->item_quantity,
                    ];
                }

                $orderData = [
                    'order_id' => $order->id,
                    'order_details' => $orderItemsArray,
                    'order_type' => ($order->order_status == 'internal') ? 'Internal' : 'Delivery',
                    'order_total_price' => $order->order_total_price,
                ];
            } else {
                // إذا ما في طلب، نعطي بيانات فارغة أو null
                $orderData = [
                    'order_id' => null,
                    'order_details' => [],
                    'order_type' => null,
                    'order_total_price' => null,
                ];
            }

            $reservsArray[] = array_merge([
                'reservation_id' => $res->id,
                'customer_id' => $customer->id,
                'customer_name' => $customer->first_name . ' ' . $customer->last_name,
                'customer_email' => $customer->email,
                'begin_hour' => $res->begin_hour . ' ' . $res->period_shift,
                'time_period' => $res->time_period,
                'reservation_date' => $res->reservation_date,
            ], $orderData);
        }

        return response()->json([
            'message' => 'Succeeded ✔',
            'reservations_record' => $reservsArray
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    //  (دالة خاصة بالعميل)
    // input: reservation_date, event_type, note

    public function reserveFullRestaurant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservation_date' => [
                'required',
                'date',
                'after_or_equal:' . now()->addDays(8)->toDateString()
            ],
            'event_type' => 'required|string|max:255',
            'note' => 'string|nullable|max:1000'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $existingFull = Full_reservations::where('reservation_date', $request->reservation_date)->first();
        if ($existingFull)
            return response()->json(['message' => 'The restaurant is already fully booked on this date.'], 409);

        $user = auth()->user();
        $userWallet = $user->wallet;
        if(!$userWallet)
            return response()->json('Please create a wallet account first ');
        if($userWallet->customer_account_balance<125)
            return response(['message' => 'You do not have enough balance to complete the transaction'], 400);
        $userWallet->customer_account_balance -= 125 ;
        $userWallet->save();

        $newReservation =Full_reservations::create([
            'user_id' => auth()->user()->id,
            'reservation_date' => $request->reservation_date,
            'event_type' => $request->event_type,
            'note' => $request->note
        ]);

        if ($user->FSM_Token)
            {
            $firebase = new FirebaseService();
            $firebase->sendNotification(
                $user->FSM_Token,
                'Reservation Request Submitted',
                'Your full restaurant reservation request has been submitted and is pending admin approval. $125 has been deducted from your wallet.',
                [
                    'type' => 'full_reservation_requested',
                    'reservation_id' => $newReservation->id,
                    'amount_deducted' => 125
                ]);
            }

        return response()->json([
            'message' => 'Full restaurant reservation submitted successfully and is pending admin approval.',
            'reservation' => $newReservation
        ], 201);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // تعديل حجز الفعاليات
    // input: reservation_date, event_type, note, reservation_id

    public function updateFullReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|integer',
            'reservation_date' => [
                'required',
                'date',
                'after_or_equal:' . now()->addDays(2)->toDateString()
            ],
            'event_type' => 'required|string|max:255',
            'note' => 'nullable|string|max:1000'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        // جلب الحجز والتأكد أنه للمستخدم الحالي
        $reservation = Full_reservations::where('id', $request->reservation_id)
            ->where('user_id', auth()->id())
            ->first();

        if (is_null($reservation))
            return response()->json([
                'message' => 'Reservation not found or not owned by customer!'
            ], 404);

        // التحقق من أن الحجز الحالي ليس قريباً جداً (أكثر من يومين)
        $currentDate = Carbon::parse($reservation->reservation_date);
        if ($currentDate->diffInDays(Carbon::now(), false) > 2)
            return response()->json(['message' => 'Customer can only modify reservations at least 2 days in advance!'], 403);

        // التحقق من عدم وجود حجز كامل بنفس التاريخ الجديد
        $existingFull = Full_reservations::where('reservation_date', $request->reservation_date)
            ->where('id', '!=', $reservation->id)
            ->first();
        if ($existingFull)
            return response()->json([
                'message' => 'The restaurant is already fully booked on this new date.'
            ], 409);

        // التحقق من عدم وجود حجوزات طاولات عادية بنفس اليوم
        $normalReservations = Reservation::where('reservation_date', $request->reservation_date)->exists();
        if ($normalReservations)
            return response()->json([
                'message' => 'There are table reservations on this date. Please choose another date.'
            ], 409);

        $reservation->update([
            'reservation_date' => $request->reservation_date,
            'event_type' => $request->event_type,
            'note' => $request->note
        ]);
        return response()->json([
            'message' => 'Full reservation updated successfully ✔.',
            'reservation' => $reservation
        ]);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // حذف الحجز الكامل (دالة خاصة بالعميل)
    // input: fullReservationId

    public function cancelFullReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullReservationId' => 'required|integer|exists:full_reservations,id',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $fullReservation = Full_reservations::where('id', $request->fullReservationId)
            ->where('user_id', auth()->user()->id)
            ->first();

        if (is_null($fullReservation))
            return response()->json([
                'message' => 'Full reservation not found!'
            ], 404);

        $reservationDate = Carbon::parse($fullReservation->reservation_date);
        $nowPlus2Day = Carbon::now()->addDays(2)->startOfDay();
        if ($reservationDate->lessThan($nowPlus2Day))
            return response()->json([
                'message' => 'Cannot cancel full reservation less than 2 days before eventtime!'
            ], 400);

        $user = auth()->user();
        $userWallet = $user->wallet;
        if(!$userWallet)
            return response()->json('Please create a wallet account first to receive the refund.');

        $userWallet->customer_account_balance += 125;
        $userWallet->save();

        $fullReservation->delete();

    if ( $user->FSM_Token) {
        $firebase = new FirebaseService();
        $firebase->sendNotification(
            $user->FSM_Token,
            'Full Reservation Canceled',
            'Your reservation has been canceled successfully. An amount of $125 has been refunded to your wallet.',
            [
                'type' => 'full_reservation_canceled',
                'refunded_amount' => 125
            ]
        );

    }

        return response()->json([
            'message' => 'Full reservation canceled successfully.'
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // عرض حجوزات الفعاليات الحالية (دالة خاصة بالعميل)
    // token is required here.. nothing else

    public function viewCustomerFullReservations()
    {
        $reservations = Full_reservations::where('user_id', auth()->id())->get();

        if ($reservations->isEmpty())
            return response()->json([
                'message' => 'No reservations made yet.'
            ], 404);

        return response()->json([
            'message' => 'Succeeded',
            'reservations' => $reservations
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // عرض كل الحجوزات الفعاليات التي حدثت في المطعم (دالة خاصة بالأدمن)
    // Nothing is required here but token

public function viewAllNormalReservations()
{
    $reservations = Reservation::with(['customer', 'order'])->get();

    if ($reservations->isEmpty()) {
        return response()->json([
            'message' => 'No reservations found.'
        ], 404);
    }

    $reservsArray = [];

    foreach ($reservations as $res) {

        $customer_id       = $res->customer?->id;
        $customer_fullname = $res->customer ? $res->customer->first_name . ' ' . $res->customer->last_name : null;
        $customer_email    = $res->customer?->email;

        
        $order_id = null;
        $order_type = null;
        $order_total_price = null;
        $orderItemsArray = [];

        if ($res->order) {
            $order_id = $res->order->id;
            $order_type = ($res->order->order_status === 'internal') ? 'Internal' : 'Delivery';
            $order_total_price = $res->order->order_total_price;

            $orderItems = OrderItem::where('item_order_id', $res->order->id)->get();
            foreach ($orderItems as $item) {
                $dish = Dish::find($item->item_dish_id);
                $orderItemsArray[] = [
                    'dish_name' => $dish?->dish_name,
                    'quantity'  => $item->item_quantity
                ];
            }
        }

        $reservsArray[] = [
            'reservation_id'    => $res->id,
            'customer_id'       => $customer_id,
            'customer_fullname' => $customer_fullname,
            'customer_email'    => $customer_email,
            'table_number'      => $res->table_id,

            'begin_hour'        => $res->begin_hour . ' ' . $res->period_shift,
            'time_period'       => $res->time_period,
            'reservation_date'  => $res->reservation_date,

            'order_id'          => $order_id,
            'order_details'     => $orderItemsArray,
            'order_type'        => $order_type,
            'order_total_price' => $order_total_price,
        ];
    }

    return response()->json([
        'message' => 'Succeeded ✔',
        'reservations' => $reservsArray
    ], 200);
}
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // قبول أو رفض طلب حجز المطعم كامل لفعالية
    // Parameters that are required to be assigned here: reservationId, isAccepted

    public function ensureFullReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservationId' => 'required|integer|exists:full_reservations,id',
            'isAccepted' => 'required|integer|min:0|max:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $reservation = Full_reservations::find($request->reservationId);

        if ($request->isAccepted == 1)
            $reservation->status = 'approved';
        else
        {
        $reservation->status = 'rejected';

        $user = $reservation->user;
        $userWallet = $user->wallet;
        $userWallet->customer_account_balance += 125;
        $userWallet->save();

        if ($user && $user->FSM_Token) {
            $firebase = new FirebaseService();
            $firebase->sendNotification(
                $user->FSM_Token,
                'Full Reservation Rejected',
                'Your full reservation request has been rejected. An amount of $125 has been refunded to your wallet.',
                [
                    'type' => 'full_reservation_rejected',
                    'reservation_id' => $reservation->id,
                    'refund_amount' => 125
                ]
            );
            }
        }
        $reservation->save();

        $user = $reservation->user;
        if ($user && $user->FSM_Token && $request->isAccepted == 1) {
            $firebase = new FirebaseService();
            $firebase->sendNotification(
            $user->FSM_Token,
            'Full Reservation Approved',
            'Your full reservation request has been approved. We look forward to seeing you!',
            [
                'type' => 'full_reservation_approved',
                'reservation_id' => $reservation->id,
                'status' => 'approved'
            ]
        );
    }
        return response()->json(['message' => 'Reservation ' . $reservation->status], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

}
