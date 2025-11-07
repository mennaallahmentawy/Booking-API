<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     public function index()
    {
        $categories = Category::get();

        if(!$categories){
            return response()->json([
            'success' => false,
            'message' => 'nothing added yet',
        ],404);
        }


        return response()->json([
            'success' => true,
            'categories' => CategoryResource::collection($categories),
        ],200);
    }

    public function show($id)
    {
        $category = Category::find($id);

        if(!$category)
        {
            return response()->json([
                'success' => false,
                'message' => "category not found",
            ],404);
        }
        return response()->json([
                'success' => true,
                'category' => new CategoryResource($category),
        ],200);
    }

    public function store (CreatCategoryRequest $requset){

        //validation
        $requset->validated();

        //create
        $category = Category::create([
            "title" => $requset->title,
        ]);

        //responce
        if(!$category)
        {
            return response()->json([
                'success' => false,
                'message' => "Bad Request",
            ],400);
        }

        return response()->json([
                'success' => true,
                'message' => "Date created successfully",
            ],201);
    }
    public function update (UpdateCategoryRequest $requset , $id){

        //validation
        $requset->validated();

        //update
        $category = Category::find($id);

        //responce
        if(!$category)
        {
            return response()->json([
                'success' => false,
                'message' => "category not found",
            ],404);
        }

        $category->update([
            "title" => $requset->title,
        ]);

        return response()->json([
                'success' => true,
                'message' => "Date updated successfully",
            ],201);
    }

    public function destroy($id)
    {
        $category = Category::find($id);
         if(!$category)
        {
            return response()->json([
                'success' => false,
                'message' => "category not found",
            ],404);
        }
        $category->delete();

        return response()->json([
                'success' => true,
                'message' => "Date deleted successfully",
            ],200);

    }
}
