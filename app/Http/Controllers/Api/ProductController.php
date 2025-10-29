<?php

// app/Http/Controllers/Api/ProductController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function findByBarcode($barcode)
    {
        $barcode = trim($barcode);

        $product = Product::where('barcode', $barcode)->first();

        if ($product) {
            return response()->json(['status' => 'found', 'data' => $product]);
        }

        return response()->json(['status' => 'not_found'], 404);
    }
}


