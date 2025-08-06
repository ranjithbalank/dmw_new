<?php
use App\Models\Unit;
use Illuminate\Support\Facades\Route;

Route::get('/units/{unit}/departments', function(Unit $unit) {
    return $unit->departments;
});
