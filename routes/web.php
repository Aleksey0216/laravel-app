<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/{any}', function () {
    $path = public_path('frontend/' . request()->path());

    if (file_exists($path)) {
        return response()->file($path);
    }

    return File::get(public_path('frontend/index.html'));
})->where('any', '.*');
