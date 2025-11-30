<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Produtos\ProdutosController;


Route::get('/produtos','App\Http\Controllers\Produtos\ProdutosController@index')->name('produtos.index');
Route::get('/produtos/{id}','App\Http\Controllers\Produtos\ProdutosController@show')->name('produtos.show');
Route::post('/produtos','App\Http\Controllers\Produtos\ProdutosController@store')->name('produtos.store');
Route::get('/editaProdutos/{id}','App\Http\Controllers\Produtos\ProdutosController@update')->name('produtos.update');
Route::get('/produtos/{id}','App\Http\Controllers\Produtos\ProdutosController@destroy')->name('produtos.destroy');
