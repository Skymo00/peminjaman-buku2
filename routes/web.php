<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BorrowingController as AdminBorrowingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FineController as AdminFineController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\BookController as StudentBookController;
use App\Http\Controllers\Student\BorrowingController as StudentBorrowingController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('home');

Route::get('/login/admin', [AuthController::class, 'showLogin'])->defaults('role', 'admin')->name('login.admin');
Route::post('/login/admin', [AuthController::class, 'login'])->defaults('role', 'admin')->name('login.admin.authenticate');
Route::get('/login/siswa', [AuthController::class, 'showLogin'])->defaults('role', 'siswa')->name('login.siswa');
Route::post('/login/siswa', [AuthController::class, 'login'])->defaults('role', 'siswa')->name('login.siswa.authenticate');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::resource('books', AdminBookController::class)->except('show');
        Route::resource('members', AdminMemberController::class)->except('show');
        Route::resource('borrowings', AdminBorrowingController::class)->except('show');
        Route::resource('fines', AdminFineController::class)->except(['create', 'edit', 'store', 'update']);
        Route::patch('/fines/{fine}/mark-as-paid', [AdminFineController::class, 'markAsPaid'])->name('fines.mark-as-paid');
    });

Route::prefix('siswa')
    ->name('student.')
    ->middleware(['auth', 'role:siswa'])
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/books/{book}', [StudentBookController::class, 'show'])->name('books.show');
        Route::get('/profile', [StudentProfileController::class, 'show'])->name('profile.show');
        Route::patch('/profile-photo', [StudentProfileController::class, 'updatePhoto'])->name('profile-photo.update');
        Route::post('/borrowings', [StudentBorrowingController::class, 'store'])->name('borrowings.store');
        Route::patch('/borrowings/{borrowing}/return', [StudentBorrowingController::class, 'returnBook'])->name('borrowings.return');
    });
