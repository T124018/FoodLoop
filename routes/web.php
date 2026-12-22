<?php

use App\Http\Controllers\FoodController;
use Illuminate\Support\Facades\Route;

// トップページを食品一覧に移動する
Route::redirect('/', '/foods');

// 一覧・登録・詳細・編集・削除のURLをまとめて作る
Route::resource('foods', FoodController::class);

// 消費済み・廃棄済みへの変更
Route::patch('foods/{food}/status', [FoodController::class, 'updateStatus'])
    ->name('foods.status');