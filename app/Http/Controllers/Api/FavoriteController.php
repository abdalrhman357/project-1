<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Validator;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Add dishes to favorite list
    // token is required here!
    // The parameters that are required to be assigned: dish_id 

    public function addDishToFavoriteList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dish_id' => 'required|integer|exists:dishes,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $customerId = auth()->user()->id;
        $isDishExistsInFavoriteList = Favorite::where('customer_id', $customerId)
            ->where('dish_id', $request->dish_id)
            ->first();
        if ($isDishExistsInFavoriteList)
            return response()->json([
                'massage' => 'Dish is already in favorite list!.'
            ], 400);

        Favorite::create([
            'customer_id' => $customerId,
            'dish_id' => $request->dish_id
        ]);

        return response()->json([
            'massage' => 'Dish was added into favorite list succussfully✔.'
        ], 201);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // View the list of favorites
    // token is required here.. nothing else

    public function viewFavoriteList()
    {
        $customerId = auth()->id();

        $favorites = Favorite::where('customer_id', $customerId)->get();
        $dishes = [];
        foreach ($favorites as $fav)
            $dishes[] = Dish::find($fav->dish_id);

        if (empty($dishes))
            return response()->json([
                'message' => 'There are no dishes in favorite list.'
            ], 404);

        return $dishes;
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // Removing a dish from favorite list
    // token is required here!
    // The parameters that are required to be assigned: dish_id

    public function removeDishOfFavoriteList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dish_id' => ' required|integer|exists:favorites,dish_id|exists:dishes,id'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        favorite::where('customer_id', auth()->user()->id)
            ->where('dish_id', $request->dish_id)
            ->delete();

        return response()->json([
            'massage' => 'Dish has been removed from favorite list succussfully✔.'
        ], 200);
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

}
