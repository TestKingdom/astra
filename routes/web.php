<?php

use App\Http\Controllers\CategoryController;
use App\Models\Category;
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

Route::get('/add_category',function () {
    return view('add_category',["category"=>Category::where('status',1)->get()]);
});

Route::post('/addcategory',[CategoryController::class,"addcat"]);

Route::get('/listcat',[CategoryController::class, "listcat"]);
