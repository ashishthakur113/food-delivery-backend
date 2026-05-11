<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;

class FoodController extends Controller
{

    public function index()
    {
        $foods = Food::latest()->get();
        return response()->json($foods);
    }


    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|min:2|max:30',
            'price' => 'required|numeric|min:0|max:10000',
            'description' => 'required|string|min:15|max:500',
            'category' => 'required|string|min:3|max:20',
            'type' => 'required|in:veg,non-veg',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'

        ]);

        $imageName = time() . '.' . $request->image->extension();

        $request->image->move(
            public_path('foods'),
            $imageName
        );

        $food = Food::create([

            'user_id' => auth()->id(),
            'name' => $request->name,
            'image' => $imageName,
            'price' => $request->price,
            'description' => $request->description,
            'category' => $request->category,
            'type' => $request->type,

        ]);


        return response()->json([
            'message' => 'Food Item Created Successfully',
            'data' => $food
        ], 201);
    }

      public function search($term)
       {
           $foods = Food::where('name', 'LIKE', "%{$term}%")
               ->orWhere('category', 'LIKE', "%{$term}%")
               ->orWhere('type', 'LIKE', "%{$term}%")
               ->get();
       
           return response()->json($foods);
       }

    public function show(string $id)
    {
        $food = Food::findOrFail($id);
        return response()->json($food);
    }


    public function update(Request $request, string $id)
    {
        $food = Food::find($id);

        if (!$food) {
            return response()->json([
                'message' => 'Food Item Not Found'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|min:6|max:30',
            'price' => 'required|numeric|min:0|max:10000',
            'description' => 'required|string|min:15|max:500',
            'category' => 'required|string|min:3|max:20',
            'type' => 'required|in:veg,non-veg',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);


        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('foods'),
                $imageName
            );
            $food->image = $imageName;
        }

        $food->name = $request->name;
        $food->price = $request->price;
        $food->description = $request->description;
        $food->category = $request->category;
        $food->type = $request->type;
        $food->save();


        return response()->json([
            'message' => 'Food Updated Successfully',
            'data' => $food

        ]);
    }

    public function destroy(string $id)
    {

        $food = Food::find($id);

        if (!$food) {

            return response()->json([
                'message' => 'Food Not Found'
            ], 404);
        }


        if (
            $food->image &&
            file_exists(public_path('foods/' . $food->image))
        ) {
            unlink(public_path('foods/' . $food->image));
        }

        $food->delete();
        
        return response()->json([
            'message' => 'Food Deleted Successfully'
        ]);
    }
}