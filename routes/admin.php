<?php

use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\BaristaController;
use App\Http\Controllers\Admin\CommunityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PartnershipController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VipMemberController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::patch('/reservations/{reservation}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
Route::patch('/reservations/{reservation}/complete', [ReservationController::class, 'complete'])->name('reservations.complete');

Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
Route::post('/menus/categories', [MenuController::class, 'storeCategory'])->name('menus.categories.store');
Route::delete('/menus/categories/{category}', [MenuController::class, 'destroyCategory'])->name('menus.categories.destroy');
Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
Route::patch('/menus/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
Route::patch('/menus/{menu}/bestseller', [MenuController::class, 'bestseller'])->name('menus.bestseller');

Route::resource('promos', PromoController::class)->except(['create', 'show']);
Route::resource('galleries', GalleryController::class)->only(['index', 'store', 'destroy']);
Route::resource('testimonials', TestimonialController::class)->except(['create', 'show']);
Route::resource('baristas', BaristaController::class)->except(['create', 'show']);
Route::resource('careers', CareerController::class)->except(['create', 'show']);
Route::patch('/career-applications/{application}', [CareerController::class, 'updateApplication'])->name('career-applications.update');

Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
Route::patch('/communities/{community}/approve', [CommunityController::class, 'approve'])->name('communities.approve');
Route::patch('/communities/{community}/reject', [CommunityController::class, 'reject'])->name('communities.reject');

Route::get('/settings', [WebsiteSettingController::class, 'edit'])->name('settings.edit');
Route::put('/settings', [WebsiteSettingController::class, 'update'])->name('settings.update');

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/roles', [UserController::class, 'storeRole'])->name('roles.store');
Route::delete('/roles/{role}', [UserController::class, 'destroyRole'])->name('roles.destroy');
Route::patch('/users/{user}/role', [UserController::class, 'assignRole'])->name('users.assign-role');
Route::get('/logs', [UserController::class, 'logs'])->name('logs.index');

Route::resource('events', EventController::class)->except(['create', 'show']);
Route::resource('vip-members', VipMemberController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('news', NewsController::class)->except(['create', 'show']);
Route::resource('partnerships', PartnershipController::class)->except(['show']);
Route::patch('/partnership-inquiries/{inquiry}', [PartnershipController::class, 'updateInquiry'])->name('partnership-inquiries.update');
Route::delete('/partnership-inquiries/{inquiry}', [PartnershipController::class, 'destroyInquiry'])->name('partnership-inquiries.destroy');
