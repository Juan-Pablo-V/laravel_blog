<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;

Route::get('',[HomeController::class,'index'])->name("admin.home");

Route::resource('categories',CategoryController::class)->names("admin.categories");

Route::resource('tags',TagController::class)->names("admin.tags");

Route::resource('posts',AdminPostController::class)->names("admin.posts");

Route::resource('users',UserController::class)->names("admin.users");
