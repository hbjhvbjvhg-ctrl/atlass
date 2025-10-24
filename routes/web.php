<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BorrowRequestTestController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AdminWishlistController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowRequestController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/livre/{book}', [HomeController::class, 'show'])->name('book.show');
Route::get('/home/events/{event}', [HomeController::class, 'showEvent'])->name('home.events.show');

// Public community and event viewing
Route::get('/communities/{community}', \App\Http\Livewire\Communities\ShowCommunity::class)
    ->name('communities.show');
Route::get('/events/{event}', \App\Http\Livewire\Events\ShowEvent::class)
    ->name('events.show');

// Guest routes (not logged in)
Route::middleware('guest')->group(function () {
    Route::get('/register', \App\Http\Livewire\Auth\Register::class)->name('register');
    Route::get('/login', \App\Http\Livewire\Auth\Login::class)->name('login');
    Route::get('/login/forgot-password', \App\Http\Livewire\Auth\ForgotPassword::class)->name('forgot-password');
    Route::get('/reset-password/{token}', \App\Http\Livewire\Auth\ResetPassword::class)->name('password.reset');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    // Dashboard and user management
    Route::get('/dashboard', \App\Http\Livewire\Dashboard::class)->name('dashboard');
    Route::get('/billing', \App\Http\Livewire\Billing::class)->name('billing');
    Route::get('/profile', \App\Http\Livewire\Profile::class)->name('profile');
    Route::get('/tables', \App\Http\Livewire\Tables::class)->name('tables');
    Route::get('/static-sign-in', \App\Http\Livewire\StaticSignIn::class)->name('sign-in');
    Route::get('/static-sign-up', \App\Http\Livewire\StaticSignUp::class)->name('static-sign-up');
    Route::get('/rtl', \App\Http\Livewire\Rtl::class)->name('rtl');
    Route::get('/virtual-reality', \App\Http\Livewire\VirtualReality::class)->name('virtual-reality');
    Route::get('/user-profile', \App\Http\Livewire\LaravelExamples\UserProfile::class)->name('user-profile');
    Route::get('/user-management', \App\Http\Livewire\LaravelExamples\UserManagement::class)->name('user-management');
    
    // Community management
    Route::get('/community', \App\Http\Livewire\Community\Index::class)->name('community.index');
    Route::get('/community/create', \App\Http\Livewire\Community\Create::class)->name('community.create');
    Route::get('/community/{id}/edit', \App\Http\Livewire\Community\Edit::class)->name('community.edit');
    
    // Community join/leave
    Route::post('/communities/{community}/join', [CommunityController::class, 'join'])->name('communities.join');
    Route::post('/communities/{community}/leave', [CommunityController::class, 'leave'])->name('communities.leave');
    
    // Events management
    Route::get('/events', \App\Http\Livewire\Events\ListEvents::class)->name('events.index');
    Route::get('/events/create', \App\Http\Livewire\Events\CreateEvent::class)->name('events.create');
    Route::get('/events/{id}/edit', \App\Http\Livewire\Events\EditEvent::class)->name('events.edit');
    
    // Books CRUD
    Route::resource('books', BookController::class);
    
    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::patch('/reviews/{review}/flag', [ReviewController::class, 'flag'])->name('reviews.flag');
    
    // Wishlist Routes
    Route::resource('wishlist', WishlistController::class);
    Route::post('wishlist/{wishlist}/vote', [WishlistController::class, 'toggleVote'])->name('wishlist.vote');
    Route::post('wishlist/{wishlist}/feedback', [WishlistController::class, 'submitFeedback'])->name('wishlist.feedback');
    Route::get('wishlist-browse', [WishlistController::class, 'browse'])->name('wishlist.browse');
    
    // Admin Wishlist Management
    Route::prefix('admin/wishlist')->name('admin.wishlist.')->group(function () {
        Route::get('/', [AdminWishlistController::class, 'index'])->name('index');
        Route::get('/dashboard', [AdminWishlistController::class, 'dashboard'])->name('dashboard');
        Route::get('/{wishlist}', [AdminWishlistController::class, 'show'])->name('show');
        Route::post('/{wishlist}/update-status', [AdminWishlistController::class, 'updateStatus'])->name('update-status');
        Route::post('/{wishlist}/link-book', [AdminWishlistController::class, 'linkToBook'])->name('link-book');
        Route::post('/{wishlist}/create-book', [AdminWishlistController::class, 'createBook'])->name('create-book');
        Route::post('/bulk-update', [AdminWishlistController::class, 'bulkUpdate'])->name('bulk-update');
    });

    // Reclamations CRUD
    Route::resource('reclamations', ReclamationController::class);
    Route::patch('/reclamations/{reclamation}/bien-recu', [ReclamationController::class, 'bienRecu'])
     ->name('reclamations.bienRecu');

    // Borrow Requests Management
    Route::get('borrow-requests', [BorrowRequestController::class, 'index'])->name('borrow-requests.index');
    Route::post('borrow-requests', [BorrowRequestController::class, 'store'])->name('borrow-requests.store');
    Route::patch('borrow-requests/{borrowRequest}/approve', [BorrowRequestController::class, 'approve'])->name('borrow-requests.approve');
    Route::patch('borrow-requests/{borrowRequest}/reject', [BorrowRequestController::class, 'reject'])->name('borrow-requests.reject');
    Route::patch('borrow-requests/{borrowRequest}/return', [BorrowRequestController::class, 'markAsReturned'])->name('borrow-requests.return');
    Route::patch('borrow-requests/{borrowRequest}/cancel', [BorrowRequestController::class, 'cancel'])->name('borrow-requests.cancel');
});

// Test route (public)
Route::get('/test-borrow-request', [BorrowRequestTestController::class, 'test']);