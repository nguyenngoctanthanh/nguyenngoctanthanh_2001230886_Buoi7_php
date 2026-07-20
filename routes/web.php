<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Models\Article;

Route::get('/', function () {
    return view('welcome');
});

// Bài 1
Route::get('/articles/page/{page}', function ($page) {
    return "Trang bài viết số: " . (int)$page;
})->whereNumber('page')->name('articles.page');

Route::get('/articles/slug/{slug?}', function ($slug = 'khong-co-slug') {
    return "Slug: " . $slug;
})->where('slug', '[a-z0-9-]+');

// Route admin
Route::prefix('admin')->group(function () {
    Route::get('/articles', function () {
        return 'Quản trị bài viết';
    })->name('admin.articles.index');
});

// Bài 6 - Route Model Binding
Route::get('/articles/show/{article}', function (Article $article) {

    return response()->json([
        'id' => $article->id,
        'title' => $article->title,
        'body' => $article->body,
    ]);

});

// Bài 2
Route::resource('articles', ArticleController::class);