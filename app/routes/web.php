<?php


use App\Livewire\Notes;
use Illuminate\Support\Facades\Route;


Route::get('/', Notes::class);


//Route::get('/', function () {
//    return view('notes-page');
//});

