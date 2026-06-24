<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    // 1. Render the main dashboard grid template view
    public function index()
    {
        // Fetches your live inventory array directly from your active Spring Boot API
        $response = Http::get('http://localhost:8080/api/products');
        $products = $response->json() ?? [];

        return view('products.index', compact('products'));
    }

    // 2. Intelligent Router: Handles both Creation and Mutation Form Submissions
    public function store(Request $request)
    {
        $id = $request->input('id');
        
        // Fetch current records from Spring Boot to analyze if the ID matches an existing row
        $checkResponse = Http::get("http://localhost:8080/api/products");
        $products = $checkResponse->json() ?? [];
        
        $isExistingProduct = false;
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                $isExistingProduct = true;
                break;
            }
        }

        // Pack the payload structure exactly how your Java Entity properties are spelled
        $payload = [
            'name'  => $request->input('name'),
            'price' => (double) $request->input('price'),
            'stock' => (int) $request->input('stock'),
        ];

        if ($isExistingProduct) {
            // MATCH FOUND: Issue a PUT request targeting that specific ID path variable
            Http::put("http://localhost:8080/api/products/{$id}", $payload);
            $alertMessage = "Inventory details for ID #{$id} updated successfully!";
        } else {
            // NO MATCH: Include the ID in the body payload and issue a standard POST request
            $payload['id'] = (int) $id; 
            Http::post("http://localhost:8080/api/products", $payload);
            $alertMessage = "Brand new product record generated successfully!";
        }

        // Bounce back to your Tailwind grid view with a success notification banner
        return redirect()->back()->with('success', $alertMessage);
    }

    public function destroy($id)
    {
        $response = Http::delete("http://localhost:8080/api/products/{$id}");

        if($response->successful()) {
            return redirect()->back()->with('success', "Product with ID #{$id} deleted successfully!");
        } else {
            return redirect()->back()->with('error', "Failed to delete product with ID #{$id}.");
        }
        return redirect()->back()-> with('success', "Product with ID #{$id} deleted successfully!");
        
    }
}