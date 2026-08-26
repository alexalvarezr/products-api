<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index(Request $request): JsonResponse
    {
        $query = Product::query();
        
        if($request->filled('name')){
            $query->where('name', 'like', '%' . $request->string('name'). '%');
        }

       if  ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        } 

        $products = $query->latest()->paginate(15);

        return response()->json([
            'data' => $products->items(),
            'meta' => [
                'total' => $products->total(),
                'page' => $products->currentPage(),
                'per_page' => $products->perPage(),
                'last_page' => $products->lastPage(),
            ],
            
        ]);
    }

    
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    


        $product = Product::create($data);

        return response()->json([
            'message' => 'Product created',
            'data' => $product,
        ],201);
    }


        

    public function show(Product $product): JsonResponse
    {
        return response()->json(['data' => $product]);

    }

   
    public function update(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);


        $product->update($data);
    
        return response()->json([
            'message' => 'Product updated',
            'data' => $product->fresh(),
        ]);
        
    }

    public function destroy(Product $product): JsonResponse
    {
        $product-detele();
 
        return response()->json([
            'message' => 'Product deleted',
        ]);


    }
}
