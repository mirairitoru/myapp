<?php

use App\Http\Controllers\PostController;
use App\Livewire\Dashboard;
use App\Livewire\Posts\CreatePost;
use App\Livewire\Posts\EditPost;
use App\Livewire\Posts\MyPosts;
use App\Livewire\Posts\ShowPost;
use App\Livewire\Posts\ShowPosts;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('/posts/create', CreatePost::class)->name('posts.create');
    Route::get('/posts/{post}', ShowPost::class)->name('post');
    Route::get('/posts/{post}/edit', EditPost::class)->name('posts.edit');
    Route::get('/my-posts', MyPosts::class)->name('my-posts');
});

Route::get('/posts', ShowPosts::class)->name('posts');

require __DIR__.'/settings.php';
