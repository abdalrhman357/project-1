<?php

// Testing 2

use App\Http\Controllers\Api\AdminsController;
use App\Http\Controllers\Api\DeliveryDriverController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\PointsController;
use App\Http\Controllers\Api\ReserveController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\DishesController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix('auth')->group(function () {
    // token is not required here
    /* The parameter isItFirstStep is always required to be assigned, and it be assigned 1 or 0:
    if isItFirstStep == 1 :
    The parameters that are required to be assigned: first_name, email, password, isItFirstStep
    The parameters that can be assigned as null: last_name, personal_photo

    and if isItFirstStep == 0 :
    The parameters that are required to be assigned: email (Be assigned by front-end team), code
    */
    Route::post('/register', [UserController::class, 'register']);

    // token is not required here
    // The parameters that are required to be assigned: email, password
    Route::post('/login', [UserController::class, 'login']);

    // token is not required here
    /* The parameter isItFirstStep is always required to be assigned, and it be assigned 1 or 0:
        if isItFirstStep == 1 :
        The parameters that are required to be assigned: email

        and if isItFirstStep == 0 :
        The parameters that are required to be assigned: email (Be assigned by front-end team), code
    */
    Route::post('/forgetPassword', [UserController::class, 'forgetPassword']);

    // token is not required here
    // The parameters that are required to be assigned: password
    Route::post('/resetPassword', [UserController::class, 'resetPassword']);

    // .
    Route::get('/logout', [UserController::class, 'logout']);

    // This function is therefor we need it later.
    // .
    Route::get('/refreshToken', [UserController::class, 'refresh']);



    //---------------------------------------------------------------------------------------------------------

    // please all customer routes put it here

    Route::middleware(['check.customer'])->group(function () {
        //users:
        Route::get('/showCustomerProfile', [UserController::class, 'showCustomerProfile']);

        // The parameters that can be assigned as null: first_name, last_name, password, personal_photo
        Route::post('/editCustomerProfile', [UserController::class, 'editCustomerProfile']);

        // Parameters that are required to be assigned: order_id
        Route::get('/viewEnsuringBarcodeOfOrder', [DeliveryDriverController::class, 'viewEnsuringBarcodeOfOrder']);

        // Categories:
        Route::get('/viewAllCategories', [CategoriesController::class, 'viewAllCategories']);
        // The parameters that are required to be assigned: category_id
        Route::get('/viewDishesOfOneCategory', [DishesController::class, 'viewDishesOfOneCategory']);

        // Order:
        // The parameters that are required to be assigned: JSON: array(dishes):{id, quantity}
        Route::post('/createOrder', [OrderController::class, 'createOrder']); // to create order
        Route::get('/getAllOrdersOfCustomer', [OrderController::class, 'getAllOrdersOfCustomer']); // to get all orders for user

        // Favorites
        // Add dishes to favorite list
        // The parameters that are required to be assigned: dish_id
        Route::post('/addDishToFavoriteList', [FavoriteController::class, 'addDishToFavoriteList']);
        // View the list of favorites
        Route::get('/viewFavoriteList', [FavoriteController::class, 'viewFavoriteList']);
        // Removing a dish from favorite list
        // The parameters that are required to be assigned: dish_id
        Route::delete('/removeDishOfFavoriteList', [FavoriteController::class, 'removeDishOfFavoriteList']);

        // Charge a wallet account for a customer
        // token is required here
        // The parameters that are required to be assigned: customer_email, amount_to_charge
        Route::post('/doElectronicPayment', [WalletController::class, 'doElectronicPayment']);

        //reservation
        // The parameters that are required to be assigned: begin_hour , time_period ,reservation_date
        Route::post('/reserveTable', [ReserveController::class, 'reserveTable']);
        /*.. and (table number ,
        and value is 0 or 1, where 0 means the customer
        has reserved but not ordered,
        and 1 means the customer has reserved and ordered).*/
        Route::post('/orderAfterReservation', [OrderController::class, 'orderAfterReservation']);
        // input: begin_hour, time_period, period_shift, reservation_date
        // تعديل الحجز العادي
        // input: begin_hour, time_period, period_shift, reservation_date
        Route::post('/updateNormalReservation', [ReserveController::class, 'updateNormalReservation']);
        // حذف الحجز العادي (دالة خاصة بالعميل)
        // Parameters that are required to be assigned here: reservationId
        Route::delete('/cancelNormalReservation', [ReserveController::class, 'cancelNormalReservation']);
        //  (دالة خاصة بالعميل)
        // input: reservation_date, event_type, note
        Route::get('/viewCustomerNormalReservations', [ReserveController::class, 'viewCustomerNormalReservations']);
        //  (دالة خاصة بالعميل)
        // input: reservation_date, event_type, note
        Route::post('/reserveFullRestaurant', [ReserveController::class, 'reserveFullRestaurant']);

        // تعديل حجز الفعاليات
        // input: reservation_date, event_type, note, reservation_id
        Route::post('/updateFullReservation', [ReserveController::class, 'updateFullReservation']);

        // حذف حجز الفعاليات (دالة خاصة بالعميل)
        // input: fullReservationId
        Route::delete('/cancelFullReservation', [ReserveController::class, 'cancelFullReservation']);
        // عرض حجوزات الفعاليات الحالية (دالة خاصة بالعميل)
        Route::get('/viewCustomerFullReservations', [ReserveController::class, 'viewCustomerFullReservations']);


        // Dishes:
        Route::get('/viewAllDishes', [DishesController::class, 'viewAllDishes']);
        //The parameters that are required to be assigned: search_word
        Route::post('/searchForDish', [DishesController::class, 'searchForDish']);
        // عرض الأطباق الأكثر مبيعاً (أعلى 5 أطباق)
        Route::get('/viewTopSoldDishes', [DishesController::class, 'viewTopSoldDishes']);
        // عرض الأطباق ذات الخصومات في المطعم
        Route::get('/viewDishesWithDiscount', [DishesController::class, 'viewDishesWithDiscount']);
        Route::Delete('/cancelOrder', [OrderController::class, 'cancelOrder']);
        Route::Post('/editOrder', [OrderController::class, 'editOrder']);
        // The parameters that are required to be assigned: order_id, customer_rate
        Route::Post('/makeRate', [OrderController::class, 'makeRate']);


        // Points:
        // Nothing is required here but token
        Route::get('/viewCustomerPointsRecord', [PointsController::class, 'viewCustomerPointsRecord']);
        // Nothing is required here but token
        Route::get('/viewCustomerPointsBalance', [PointsController::class, 'viewCustomerPointsBalance']);
        // Nothing is required here but token
        Route::get('/convertCustomerPointsIntoWallet', [PointsController::class, 'convertCustomerPointsIntoWallet']);

        // Parameters that are required to be assigned: order_id, ensuring_barcode
        Route::post('/ensureReceivingOrderToCustomer', [DeliveryDriverController::class, 'ensureReceivingOrderToCustomer']);


        //---------------------------------------------------------------------------------------------------------

    });

    // please all driver routes put it here

    Route::middleware(['check.delivery'])->group(
        function () {

            // Nothing is required here but token
            Route::get('/getDeliveringOrdersForDeliveryDriver', [DeliveryDriverController::class, 'getDeliveringOrdersForDeliveryDriver']);

            // Parameters that are required to be assigned: order_id
            Route::post('/takeOrderForDelivering', [DeliveryDriverController::class, 'takeOrderForDelivering']);

            // Nothing is required here but token
            Route::get('/viewTakenOrdersOfDeliveryDriver', [DeliveryDriverController::class, 'viewTakenOrdersOfDeliveryDriver']);



        }
    );

    //---------------------------------------------------------------------------------------------------------

    // please all admin routes put it here

    Route::middleware(['check.admin'])->group(function () {
        // Categories:
        // !
        // The parameters that are required to be assigned: category_name, category_description, category_dishes_count
        // The parameters that can be assigned as null: category_photo
        Route::post('/addNewCategory', [CategoriesController::class, 'addNewCategory']);
        // !
        // The parameters that are required to be assigned: category_id
        // The parameters that can be assigned as null: category_name ,category_description ,category_dishes_count ,category_photo
        Route::post('/editCategory', [CategoriesController::class, 'editCategory']);
        // !
        // The parameters that are required to be assigned: category_id
        Route::delete('/deleteCategory', [CategoriesController::class, 'deleteCategory']);

        // Dishes:
        // The parameters that are required to be assigned: dish_name, dish_description, dish_price, dish_serves, category_id
        // The parameters that can be assigned as null: dish_photo
        Route::post('/addNewDish', [DishesController::class, 'addNewDish']);
        // The parameters that are required to be assigned: dish_id
        // The parameters that can be assigned as null: dish_name ,dish_description ,dish_price ,dish_photo, dish_serves, category_id
        Route::post('/editDish', [DishesController::class, 'editDish']);
        // The parameters that are required to be assigned: dish_id
        Route::delete('/deleteDish', [DishesController::class, 'deleteDish']);
        // Make a discount to a dish
        // The parameters that are required to be assigned: dish_id, discount_percentage
        Route::post('/makeDiscount', [DishesController::class, 'makeDiscount']);

        // Dashboard:
        Route::get('/viewAllCustomers', [UserController::class, 'viewAllCustomers']);
        // The parameters that are required to be assigned: customerId
        Route::delete('/deleteCustomer', [UserController::class, 'deleteCustomer']);
        // Parameters that are required to be assigned: first_name, last_name, email, password
        // Parameters that can be null: personal_photo
        Route::post('/addNewDeliveryDriver', [DeliveryDriverController::class, 'addNewDeliveryDriver']);
        // Parameters that are required to be assigned: delivery_driver_id
        // Parameters that can be null: new_first_name, new_last_name, new_password, new_personal_photo
        Route::post('/editDeliveryDriverInfo', [DeliveryDriverController::class, 'editDeliveryDriverInfo']);
        // Parameters that are required to be assigned: delivery_driver_id
        Route::delete('/deleteDeliveryDriver', [DeliveryDriverController::class, 'deleteDeliveryDriver']);
        // Nothing is required here but token
        Route::get('/viewAllDeliveryDrivers', [DeliveryDriverController::class, 'viewAllDeliveryDrivers']);
        // Nothing is required here but token
        Route::get('/viewAllDeliveriesMovements', [DeliveryDriverController::class, 'viewAllDeliveriesMovements']);
        // Search for a user
        // The parameters that are required to be assigned: first_name
        Route::post('/searchForUser', [AdminsController::class, 'searchForUser']);

        // Reservation:
        // عرض كل الحجوزات التي حدثت في المطعم (دالة خاصة بالأدمن)
        Route::get('/viewAllFullReservations', [ReserveController::class, 'viewAllFullReservations']);
        // عرض كل الحجوزات العادية التي حدثت في المطعم (دالة خاصة بالأدمن)
        // Nothing is required here but token
        Route::get('/viewAllNormalReservations', [ReserveController::class, 'viewAllNormalReservations']);
        // قبول أو رفض طلب حجز المطعم كامل لفعالية
        // Parameters that are required to be assigned here: reservationId, isAccepted
        Route::post('/ensureFullReservation', [ReserveController::class, 'ensureFullReservation']);
        // Dashboard للتحقق فيما كان الأدمن يمتلك صلاحية الوصول إلى هذا الخيار من الـ
        // parameters that are required to be assigned: choice_number
        Route::post('/checkAdminAccess', [AdminsController::class, 'checkAdminAccess']);
        // Parameters that are required to be assigned: first_name, last_name, email, password, permissions_array
        // Parameters that can be null: personal_photo
        Route::post('/addNewAdmin', [AdminsController::class, 'addNewAdmin']);
        // Parameters that are required to be assigned: admin_id
        // Parameters that can be null:  new_first_name, new_last_name, new_password, new_personal_photo, new_permissions_array
        Route::post('/editAdminInfo', [AdminsController::class, 'editAdminInfo']);
        // Parameters that are required to be assigned: admin_id
        Route::delete('/deleteAdmin', [AdminsController::class, 'deleteAdmin']);
        // Nothing is required here but token
        Route::get('/viewAllAdmins', [AdminsController::class, 'viewAllAdmins']);
        // Nothing is required here but token
        Route::get('/viewLogRecords', [AdminsController::class, 'viewLogRecords']);
        // Nothing is required here but token
        Route::get('/getAllDueOrdersFromTheDriver', [AdminsController::class, 'getAllDueOrdersFromTheDriver']);
        //delivery_driver_id and token is required here
        Route::post('/confirmDriverPaymentReceived', [AdminsController::class, 'confirmDriverPaymentReceived']);




        // Wallets:
        // The parameters that are required to be assigned: first_name, last_name, email, password
        // The parameters that can be null: personal_photo
        Route::post('/addNewWalletEmployee', [WalletController::class, 'addNewWalletEmployee']);
        // The parameters that are required to be assigned: wallet_employee_id
        // The parameters that can be null:  new_first_name, new_last_name, new_password, new_personal_photo
        Route::post('/editWalletEmployeeInfo', [WalletController::class, 'editWalletEmployeeInfo']);
        // The parameters that are required to be assigned: wallet_employee_id
        Route::delete('/deleteWalletEmployee', [WalletController::class, 'deleteWalletEmployee']);

        Route::get('/viewAllWalletEmployee', [WalletController::class, 'viewAllWalletEmployee']);

        //discount
        Route::post('/setSpecialDiscount', [AdminsController::class, 'setSpecialDiscount']);



    });

    //---------------------------------------------------------------------------------------------------------

    // please all wallet employee routes put it here

    Route::middleware(['check.wallet.employee'])->group(function () {
        // Wallet

        // Creating a wallet account for a customer
        //
        // The parameters that are required to be assigned: customer_email

        Route::post('/createWalletAccountForCustomer', [WalletController::class, 'createWalletAccountForCustomer']);

        // Charge a wallet account for a customer
        //
        // The parameters that are required to be assigned: customer_email, amount_to_charge
        Route::post('/chargeWalletAccountForCustomer', [WalletController::class, 'chargeWalletAccountForCustomer']);

        // Delete a wallet
        //
        // The parameters that are required to be assigned: wallet_id
        Route::delete('/deleteWalletAccount', [WalletController::class, 'deleteWalletAccount']);

        // Viewing all wallet accounts
        //
        Route::get('/viewAllWalletAccounts', [WalletController::class, 'viewAllWalletAccounts']);

        // search for a wallet account
        //
        // The parameters that are required to be assigned: first_name
        Route::post('/searchForWalletAccount', [WalletController::class, 'searchForWalletAccount']);

        // Internal function
        // Check whether customer has a wallet account
        // The parameters that are required to be assigned: customer_id
        Route::post('/doesCustomerHaveWalletAccount', [WalletController::class, 'doesCustomerHaveWalletAccount']);






    });
});

//---------------------------------------------------------------------------------------------------------
