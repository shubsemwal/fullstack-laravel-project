<?php
use Illuminate\Support\Facades\Route;
use App\Models\Distributor;
use Illuminate\Http\Request;

Route::get('/distributors', function (Request $request) {
    return Distributor::all();
});
