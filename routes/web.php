<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyListController;
use App\Http\Controllers\PropertyDetailController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\UserController;
use App\Models\Property;
use Illuminate\Support\Facades\Route;

// ======= Public Routes =======
Route::get('/', function () {
    $properties = Property::latest()->take(6)->get();
    return view('welcome', compact('properties'));
});

Route::get('/propertylist', [PropertyListController::class, 'index'])->name('propertylist');

// Property Detail — public
Route::get('/property/{id}', [PropertyDetailController::class, 'show'])->name('property.detail');

// ======= Protected Routes =======
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard — sirf Admin + Agent
    Route::get('/dashboard', function () {
        if (auth()->user()->isUser()) {
            return redirect()->route('propertylist');
        }
        return view('dashboard');
    })->name('dashboard');

    // Profile — sab
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Message bhejne ka route
    Route::post('/property/{id}/message', [MessageController::class, 'store'])->name('message.send');

    // Messages list — Admin + Agent
    Route::get('/messages', [MessageController::class, 'index'])
        ->middleware(['role:admin,agent'])
        ->name('messages.index');

    // Conversation — property_id + user_id (Agent ya User dono access kar sakte hain)
    Route::get('/conversation/{property_id}/{user_id}', [MessageController::class, 'conversation'])
        ->name('conversation');

    // Reply route
    Route::post('/conversation/{property_id}/{user_id}/reply', [MessageController::class, 'reply'])
        ->name('message.reply');

    // Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Admin + Agent only
    Route::middleware(['role:admin,agent'])->group(function () {
        Route::resource('properties', PropertyController::class)->except(['index', 'show']);
        Route::resource('rooms', RoomController::class)->except(['index']);
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    });
});

require __DIR__ . '/auth.php';