<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
     //show all
    public function getAllProduct(){
        $products = Product::all();
        return response() ->json($products);
    }

    //show by id
    public function showProduct($id)
{
    $item = Product::findOrFail($id);

    return response()->json($item);
}

//create
public function storeProduct(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'required|string|max:255',
        'description' => 'nullable|string',
        'color' => 'nullable|string',
    ]);

    Product::create($validated);

    return response()->json(['message' => 'Created successfully.']);
}

//update
public function updateProduct(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'required|string|max:255',
        'description' => 'nullable|string',
        'color' => 'nullable|string',
    ]);

    $item = Product::findOrFail($id);
    $result = $item->update($validated);

    return response()->json([
        'message' => 'Updated successfully.',
        'success' => $result,
        'data' => $item->fresh()
    ]);
}

//delete

public function destroyProduct($id)
{
    $item = Product::findOrFail($id);
    $item->delete();

    return response()->json(['message' => 'Deleted successfully.']);
}
}
