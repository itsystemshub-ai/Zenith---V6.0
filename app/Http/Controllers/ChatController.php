<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function search(Request $request)
    {
        $query = Str::lower($request->input('message'));
        $json = File::get(database_path('data/products.json'));
        $products = json_decode($json, true);
        
        $results = [];

        // Basic "AI" Logic: Keyword matching
        foreach ($products as $product) {
            $productText = Str::lower($product['name'] . ' ' . $product['category'] . ' ' . ($product['attributes']['tags'][0] ?? ''));
            
            // Check for keyword matches
            if (Str::contains($productText, explode(' ', $query))) {
                $results[] = $product;
            }
        }

        return response()->json([
            'results' => array_slice($results, 0, 3), // Return top 3 matches
            'count' => count($results)
        ]);
    }
}
