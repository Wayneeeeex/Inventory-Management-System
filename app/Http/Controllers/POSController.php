<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class POSController extends Controller
{
    public function index()
    {
        // 1. Fetch data from your active Java Spring Boot backend
        // Make sure this port matches whatever port your Java app is running on!
        $response = Http::get('http://localhost:8080/api/products');

        // 2. Convert the raw JSON string into a PHP array
        $products = $response->successful() ? $response->json() : [];

        // 3. Send that array over to our Blade view dashboard
        return view('dashboard', compact('products'));
    }
    public function store(Request $request)
{
    // 1. Gather input from the form fields
    $newProductData = [
        'id'    => (int) $request->input('id'),
        'name'  => $request->input('name'),
        'price' => (float) $request->input('price'),
        'stock' => (int) $request->input('stock'),
    ];

    // 2. Dispatch a HTTP POST submission straight into your Spring Boot Endpoint
    // Change port to 8080 if that is what your active Java setup uses
    Http::withHeaders([
        'Content-Type' => 'application/json'
    ])->post('http://localhost:8080/api/products', $newProductData);

    // 3. Bounce back to the homepage grid with updated items
    return redirect('/');
}
    public function destroy($id)
    {
        // Send a DELETE request to the Spring Boot API to remove the product
        Http::delete("http://localhost:8080/api/products/{$id}");

        // Redirect back to the dashboard with a success message
        return redirect()->back()->with('success', 'Product deleted successfully!');
        {}
    }
}