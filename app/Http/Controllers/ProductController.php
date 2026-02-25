<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::all();
        return response()->json($products);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ],[
            'name.required' => 'Nama produk wajib diisi',
            'name.string' => 'Nama harus berupa text',
            'name.max' => 'Maksimal 255 karakter',
            'price.required' => 'Harga wajib diisi',
            'price.integer' => 'Harga harus berupa angka',
            'stock.required' => 'Stok wajib diisi',
            'stock.integer' => 'Stok harus berupa angka',

        ]);
        $produts = Product::create($validatedData);
        return response()->json($produts, Response::HTTP_CREATED);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $products = Product::find($id);
        if($products){
            return response()->json ($products);
        } else {
            return response()->json (['message' => 'Product not found'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        $products = Product::find($id);
        if(!$products){
            return response()->json(['message' => 'Product not found'], 404);
        } 
        $products->update($validatedData);
        return response()->json(['message'=> 'Produk berhasil di update', '$products' => $products]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $products = Product::find($id);
        if(!$products){
            return response()->json(['message' => 'Product not found'], 404);
    } 
        $products->delete();
        return response()->json(['message'=> 'Produk berhasil di delete']);
    }
}
