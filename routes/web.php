<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Middleware\CRMAuth;
use App\Http\Controllers\FreeGuideController;
use App\Http\Controllers\BookingController;

Route::get('/yukon', function () {
    return view('yukon');
});

//Route::get('/free-guide', function () {
//    return view('funnels.free-guide');
//});
// Show your landing page with the modal
Route::get('/free-guide', [FreeGuideController::class, 'show'])
    ->name('free-guide');

// Serve the PDF when systeme.io redirects back
Route::get('/free-guide/download', function () {
    $path = storage_path(
        'app/public/10-Common-Mistakes-Beginner-Photographers-Make-And-How-to-Fix-Them.pdf'
    );

    return response()->download(
        $path,
        '10-Common-Mistakes-Guide.pdf'
    );
})->name('free-guide.download');


//Route::get('/free-guide', [FreeGuideController::class, 'show'])
//    ->name('free-guide.show');
//
//Route::post('/free-guide', [FreeGuideController::class, 'subscribe'])
//    ->name('free-guide.subscribe');


Route::get('/', [BlogController::class, 'home'])->name('home');

Route::get('/booking', [BookingController::class, 'show'])
    ->name('booking.show');

// Handle the POST
Route::post('/booking', [BookingController::class, 'submit'])
    ->name('booking.submit');

Route::view('/booked-form', 'funnels.sessions.mini-sessions-booked')
    ->name('booked-form');

Route::view('/style-session', 'funnels.style-session')
    ->name('style-session');

Route::view('/workshop-reserved', 'funnels.workshops.workshop-sessions-booked')
    ->name('workshop-reserved');
// Handle the POST
Route::post('/booked-form', [BookingController::class, 'submit_minisession'])
    ->name('mini-session.submit');

Route::get('/booking-mentoring', [BookingController::class, 'show_mentoring'])
    ->name('booking.show-mentoring');

// Handle the POST
Route::post('/booking-mentoring', [BookingController::class, 'submit_mentoring'])
    ->name('booking.submit-mentoring');

Route::view('/workshop-session', 'funnels.workshops.workshop-sessions')
    ->name('workshop-session');
// Handle the POST
Route::post('/workshop-session', [BookingController::class, 'submit_workshopsession'])
    ->name('workshop-session.submit');

Route::get('/contacts', [BookingController::class, 'show_contacts'])
    ->name('contacts');

// Handle the POST
Route::post('/contacts', [BookingController::class, 'submit_contacts'])
    ->name('contacts-submit');

Route::view('/testimonials', 'testimonials')
    ->name('testimonials');
Route::view('/portfolio', 'portfolio')
    ->name('portfolio');

Route::view('/portfolio/familiesAndChildren', 'layouts.portfolio.portfolio_family')
    ->name('portfolio.FaC');

Route::view('/portfolio/couplesAndIndividuals', 'layouts.portfolio.portfolio_couple')
    ->name('portfolio.CaI');


Route::view('/investments', 'investments')
    ->name('investments');

//Route::view('/contacts', 'contacts')
//    ->name('contacts');

Route::view('/mini-sessions', 'funnels.sessions.mini-sessions')
    ->name('mini-sessions');



Route::view('/for-photographers', 'for-photographers')
    ->name('for-photographers');
Route::view('/mentoring', 'mentoring')
    ->name('mentoring');
Route::view('/online-courses', 'online')
    ->name('online');
Route::view('/workshops', 'workshops')
    ->name('workshops');

// example: /blogs/my-first-post
Route::get('/blogs/post/{blog:slug}', [BlogController::class, 'blogIndividual'])
    ->name('blogs.show');

// 1️⃣ CRM login & POST handler
Route::match(['get','post'], 'crm-login', function () {
    // empty—the middleware handles GET (show form) & POST (validate)
})
    ->middleware([ CRMAuth::class ])     // ← attach the class directly
    ->name('crm.login');

// 2️⃣ Admin CRUD, all behind the same password gate
Route::middleware([ CRMAuth::class ])  // ← attach it here, too
->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('blogs', BlogController::class);
    });



// Public blog listing (not categories!)
Route::get('/blogs/{category:slug?}', [BlogController::class, 'publicIndex'])
    ->name('blogs.index');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
