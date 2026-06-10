<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::all();
    }

    public function store(Request $request)
    {

        $product = Product::create([

            'name' => $request->name,

        ]);

        return response()->json($product);

    }

    public function show($id)
    {
        return Product::find($id);
    }

    public function update(
        Request $request,
        $id
    ) {

        $product = Product::find($id);

        $product->update([

            'name' => $request->name,

        ]);

        return $product;

    }

    public function destroy($id)
    {

        Product::destroy($id);

        return response()->json([

            'message' => 'Deleted Successfully',

        ]);

    }
}
