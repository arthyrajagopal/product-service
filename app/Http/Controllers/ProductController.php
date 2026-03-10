<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/products",
     *     summary="Search products",
     *     description="Search products by keyword",
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         required=false,
     *         description="Search keyword",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product list"
     *     )
     * )
     */
    public function search(Request $request)
    {
        $query = Product::query();

        if ($request->q) {
            $query->where('name', 'LIKE', '%' . $request->q . '%');
        }

        $products = $query->paginate(10);

        return response()->json($products);
    }


    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     summary="Get product details",
     *     description="Retrieve product details by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Product ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product details"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Product not found"
     *     )
     * )
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json($product);
    }
}