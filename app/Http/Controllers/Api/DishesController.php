<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;


use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class DishesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Nothing is required here but token

    public function viewAllDishes()
    {
        $dishes = Dish::all();

        if ($dishes->isEmpty())
            return response()->json([
                'message' => 'There are no dishes in resturant system to be displayed.'
            ], 404);
        return $dishes;
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: category_id

    public function viewDishesOfOneCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|min:1|exists:categories,id',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $dishes = Dish::where('category_id', $request->category_id)->get();
        if ($dishes->isEmpty())
            return response()->json([
                'message' => 'There are no dishes in this category to be displayed.'
            ], 404);

        return $dishes;
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    //The parameters that are required to be assigned: search_word

    public function searchForDish(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'search_word' => 'required|string|min:1',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $dishes = Dish::where('dish_name', 'LIKE', '%' . $request->search_word . '%')->get();
        if ($dishes->isEmpty())
            response()->json([
                'message' => 'No resaults found.'
            ], 404);

        return response()->json([
            'message' => 'Succeeded',
            'dishes' => $dishes
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: dish_name, dish_description, dish_price, dish_serves, category_id
    // The parameters that can be assigned as null: dish_photo

    public function addNewDish(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dish_name' => 'required|string|unique:dishes',
            'dish_description' => 'required|string',
            'dish_price' => 'required|numeric',
            'dish_photo' => 'nullable|image',
            'dish_serves' => 'required|integer|min:1',
            'category_id' => 'required|integer|min:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $dish = Dish::create([
            'dish_name' => $request->dish_name,
            'dish_description' => $request->dish_description,
            'dish_price' => $request->dish_price,
            'dish_serves' => $request->dish_serves,
            'category_id' => $request->category_id,
            'created_at' => now()
        ]);

        if ($request->hasFile('dish_photo')) {
            $nameOfPhoto = $request->file('dish_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('dish_photo')->storeAs('folder_for_photos/dishes', $nameOfPhoto, 'public');
            $dish->dish_photo = '/' . $pathOfPhoto;
        }
        $dish->save();

        return response()->json([
            'message' => 'Dish has been added successfully✔.',
            'dish' => $dish
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: dish_id
    // The parameters that can be assigned as null: dish_name ,dish_description ,dish_price ,dish_photo, dish_serves, category_id

    public function editDish(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dish_id' => 'required|integer|min:1|exists:dishes,id',
            'dish_name' => 'nullable|string|unique:dishes',
            'dish_description' => 'nullable|string',
            'dish_price' => 'nullable|numeric',
            'dish_photo' => 'nullable|image',
            'dish_serves' => 'nullable|integer|min:1',
            'category_id' => 'nullable|integer|min:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $dish = Dish::find($request->dish_id);

        $dish->dish_name = $request->dish_name ?? $dish->dish_name;
        $dish->dish_description = $request->dish_description ?? $dish->dish_description;
        $dish->dish_price = $request->dish_price ?? $dish->dish_price;
        $dish->dish_serves = $request->dish_serves ?? $dish->dish_serves;
        $dish->category_id = $request->category_id ?? $dish->category_id;
        if ($request->hasFile('dish_photo')) {
            $nameOfPhoto = $request->file('dish_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('dish_photo')->storeAs('folder_for_photos/dishes', $nameOfPhoto, 'public');
            $dish->dish_photo = '/' . $pathOfPhoto;
        }
        $dish->save();

        return response()->json([
            'message' => 'Dish has been updated successfuly✔.',
            'dish' => $dish
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // The parameters that are required to be assigned: dish_id

    public function deleteDish(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dish_id' => 'required|integer|min:1|exists:dishes,id',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $dish = Dish::find($request->dish_id);
        $dish->delete();

        return response()->json([
            'message' => 'Dish has been deleted successfuly✔.',
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Make a discount to a dish (دالة خاصة بالأدمن)
    // The parameters that are required to be assigned: dish_id, discount_percentage

    public function makeDiscount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dish_id' => 'required|integer|exists:dishes,id',
            'discount_percentage' => 'required|integer|min:0|max:100'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $dishToDiscount = Dish::find($request->dish_id);
        $dishToDiscount->dish_discount_percentage = $request->discount_percentage;
        $dishToDiscount->save();

        return response()->json([
            'message' => 'Discount made successfully ✔.',
            'dish' => $dishToDiscount
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*
    // عرض الأطباق ذات الخصومات في المطعم
    // Nothing is required here but token

    public function viewDishesWithDiscount()
    {
        $dishesWithDiscount = Dish::where('dish_discount_percentage', '!=', 0)->get();
        if ($dishesWithDiscount->isEmpty())
            return response()->json([
                'message' => 'No dishes with discounts made yet in resturant system.'
            ], 404);

        return response()->json([
            'message' => 'Succeeded ✔.',
            'dishes_with_discount' => $dishesWithDiscount
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // عرض الأطباق الأكثر مبيعاً (أعلى 5 أطباق)
    // Nothing is required here but token

    public function viewTopSoldDishes()
    {
        return response()->json([
            'message' => 'Succeeded ✔',
            'top_five_dishes' => Dish::orderBy('sell_times', 'desc')->take(5)->get()
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

}
