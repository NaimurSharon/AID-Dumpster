<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MembershipController; 


Route::resource('users', UserController::class)->names('admin.users');
// Add more admin-specific routes here

