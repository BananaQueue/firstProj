<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

Route::get('/', function () {

    $posts=[];

    //$posts = Post::where('user_id', auth()->id())->get();
    //Based on Blog posts
    if(auth()->check()){
    $posts = auth()->user()->usersPosts()->latest()->get();
    //Based on user
    }

    $allPosts = Post::all();
    return view('Home', ['posts'=>$posts,'allPosts'=>$allPosts]);
});

Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);
Route::post('/login', [UserController::class, 'login']);

//Blog post related routes
Route::post('/create-post', [PostController::class, 'createPost']);
Route::get('/edit-post/{post}', [PostController::class, 'showEditScreen']);
Route::put('/edit-post/{post}', [PostController::class, 'actuallyUpdatePost']);
Route::delete('/delete-post/{post}', [PostController::class, 'deletePost']);