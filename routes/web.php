<?php

use App\Models\User;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\Admin\AttendanceController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/about', [AboutController::class, 'index'])->name('about');


// Public Registration (Before Login)
Route::get('/register-test/{service}', [ServiceController::class, 'registerForm'])->name('register-test.form');
Route::post('/register-test', [ServiceController::class, 'register'])->name('register-test.store');
/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Participant Routes (Requires Auth & Verified)
|--------------------------------------------------------------------------
*/

    Route::middleware(['auth', 'role:participant'])->name('participant.')->group(function () {

    Route::get('/dashboard', [ParticipantController::class, 'dashboard'])->middleware(['verified'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ParticipantController::class, 'profile'])->name('profile');
    Route::put('/profile', [ParticipantController::class, 'updateProfile'])->name('profile.update');
    
    // Documents
    Route::get('/documents', [ParticipantController::class, 'documents'])->name('documents');
    Route::post('/documents', [ParticipantController::class, 'uploadDocuments'])->name('documents.upload');

    // select schedule
    Route::get('/select-schedule', [ParticipantController::class, 'selectSchedule'])->name('select-schedule');
    Route::post('/select-schedule', [ParticipantController::class, 'storeSchedule'])->name('select-schedule.store');
    
    // Payment
    Route::get('/payment', [ParticipantController::class, 'payment'])->name('payment');
    Route::post('/payment', [ParticipantController::class, 'uploadPayment'])->name('payment.upload');
    
    // Test Card
    Route::get('/test-card', [ParticipantController::class, 'testCard'])->name('test-card');
    Route::get('/test-card/preview', [ParticipantController::class, 'previewTestCard'])->name('test-card.preview');   
    Route::get('/test-card/download', [ParticipantController::class, 'downloadTestCard'])->name('test-card.download');
    
    // Testimonial
    Route::get('/testimonial', [ParticipantController::class, 'testimonial'])->name('testimonial');
    Route::post('/testimonial', [ParticipantController::class, 'storeTestimonial'])->name('testimonial.store');

    Route::get('/profile', [ParticipantController::class, 'profile'])->name('profile');
    Route::put('/profile', [ParticipantController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ParticipantController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/attendance/pdf/{schedule}', [AttendanceController::class, 'pdf'])
        ->name('attendance.pdf');
});

/*
|--------------------------------------------------------------------------
| Public PDF Routes
|--------------------------------------------------------------------------
*/

Route::get('/payment/receipt/{payment}', function(\App\Models\Payment $payment) {
    return view('pdfs.receipt', compact('payment'));
})->name('payment.receipt');

Route::get('/test-card/print/{testCard}', function(\App\Models\TestCard $testCard) {
    return view('participant.test-card-pdf', [
        'testCard' => $testCard,
        'registration' => $testCard->registration
    ]);
})->name('test-card.print');


require __DIR__.'/auth.php';