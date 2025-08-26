<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;


Route::get('/', function () {

    return view('welcome');
});


// you should put static routes above dynamic routes
// route name is: posts.index
// name: is a shortcut for the route
Route::GET("/posts", [PostController::class, "index"])->name("posts.index");

Route::GET("/posts/create", [PostController::class, "create"])->name("posts.create");

Route::POST("/posts", [PostController::class, "store"])->name("posts.store");


// {post} this is a dynamic url parameter, route name is posts.show
Route::GET("/posts/{post}", [PostController::class, "show"])->name("posts.show");


Route::GET("posts/{post}/edit", [PostController::class, "edit"])->name("posts.edit");




Route::PUT("posts/{post}", [PostController::class, "update"])->name("posts.update");

Route::DELETE("posts/{post}", [PostController::class, "destroy"])->name("posts.destroy");


//Route::resource('posts', PostController::class);



