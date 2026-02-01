<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('weeee', function () {
    
    $products = json_decode(file_get_contents("/home/nipe/SimaKey/temp.txt"), true);
    var_dump($products);
    foreach ($products as $product) {
        Product::create($product);
    }
    //     Product::create([
    //        $products
    // ]);
});
