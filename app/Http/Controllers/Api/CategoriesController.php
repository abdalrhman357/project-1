<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriesController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api');
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*


    // token is required here.. nothing else

    public function viewAllCategories()
    {
        $category = Category::all();

        if ($category->isEmpty())
            return response()->json([
                'message' => 'There are no categories in resturant system to be displayed.'
            ], 404);
        return $category;
    }
    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here!
    // The parameters that are required to be assigned: category_name, category_description, category_dishes_count
    // The parameters that can be assigned as null: category_photo

    public function addNewCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string|unique:categories',
            'category_description' => 'required|string',
            'category_photo' => 'nullable|image',
            'category_dishes_count' => 'required|integer|min:1'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $category = Category::create([
            'category_name' => $request->category_name,
            'category_description' => $request->category_description,
            'category_dishes_count' => $request->category_dishes_count,
            'created_at' => now()
        ]);

        if ($request->hasFile('category_photo')) {
            $nameOfPhoto = $request->file('category_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('category_photo')->storeAs('folder_for_photos/categories', $nameOfPhoto, 'public');
            $category->category_photo = '/' . $pathOfPhoto;
        }
        $category->save();

        return response()->json([
            'message' => 'Category has been added successfully✔.',
            'category' => $category
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here!
    // The parameters that are required to be assigned: category_id
    // The parameters that can be assigned as null: category_name ,category_description ,category_dishes_count ,category_photo

    public function editCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|min:1|exists:categories,id',
            'category_name' => 'nullable|string|unique:categories',
            'category_description' => 'nullable|string',
            'category_dishes_count' => 'nullable|integer|min:1',
            'category_photo' => 'nullable|image'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $category = Category::find($request->category_id);

        $category->category_name = $request->category_name ?? $category->category_name;
        $category->category_description = $request->category_description ?? $category->category_description;
        $category->category_dishes_count = $request->category_dishes_count ?? $category->category_dishes_count;
        if ($request->hasFile('category_photo')) {
            $nameOfPhoto = $request->file('category_photo')->getClientOriginalName();
            $pathOfPhoto = $request->file('category_photo')->storeAs('folder_for_photos/categories', $nameOfPhoto, 'public');
            $category->category_photo = '/' . $pathOfPhoto;
        }
        $category->save();

        return response()->json([
            'message' => 'Category has been updated successfuly✔.',
            'category' => $category
        ], 200);
    }

    //-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*-*

    // token is required here!
    // The parameters that are required to be assigned: category_id

    public function deleteCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|exists:categories,id',
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $category = Category::find($request->category_id);

        $category->delete();
        return response()->json([
            'message' => 'Category has been deleted successfuly✔.',
        ], 200);
    }

}
