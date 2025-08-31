<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('send-mail', function () {
    Mail::raw('This is a test email from Laravel!', function ($message) {
        $message->to('techblast120@gmail.com')
                ->subject('Test Email');
    });
    return 'Test email sent successfully!';
});

Route::get('/', function () {
    return view('homepage');
});
Route::get('/service', function () {
    return view('service');
});

Route::get('/aboutus', function () {
    return view('aboutus');
});

Route::get('/whyus', function () {
    return view('whyus');
});

Route::get('/branches', function () {
    return view('branches');
});

Route::get('/pampanga', function () {
    return view('list.pampanga');
});

Route::get('/sanrafael-baliuag', function () {
    return view('list.sanrafael-baliuag');
});

Route::get('/baguio', function () {
    return view('list.baguio');
});

Route::get('/tagaytay', function () {
    return view('list.tagaytay');
});

Route::get('/bataan', function () {
    return view('list.bataan');
});

Route::get('/tarlac', function () {
    return view('list.tarlac');
});

Route::get('/launion', function () {
    return view('list.launion');
});

Route::get('/vigan', function () {
    return view('list.vigan');
});

Route::get('/dagupan', function () {
    return view('list.dagupan');
});

Route::get('/makati-mandaluyong', function () {
    return view('list.makati-mandaluyong');
});

Route::get('/batangas', function () {
    return view('list.batangas');
});

Route::get('/laoag', function () {
    return view('list.laoag');
});

Route::get('/olongapo', function () {
    return view('list.olongapo');
});

Route::get('/malolos', function () {
    return view('list.malolos');
});

Route::get('/user-homepage', function () {
    return view('user-Page.user-homepage');
})->middleware(['auth', 'verified'])->name('user.homepage');

Route::get('/user-services', function () {
    return view('user-Page.user-services');
});

Route::get('/user-whyus', function () {
    return view('user-Page.user-whyus');
});

Route::get('/user-aboutus', function () {
    return view('user-Page.user-aboutus');
});

Route::get('/user-branches', function () {
    return view('user-Page.user-branches');
});
Route::get('/user-profile', [UserController::class, 'showProfile'])->name('show-profile');

Route::get('/user-editprofile', function () {
    return view('user-Page.user-editprofile');
});

Route::get('/user-pampanga', function () {
    return view('list1.user-pampanga');
});

Route::get('/user-sanrafael', function () {
    return view('list1.user-sanrafael');
});

Route::get('/user-baguio', function () {
    return view('list1.user-baguio');
});

Route::get('/admin-appointment', function () {
    return view('admin.admin-appointment');
});

Route::get('/admin-backup&restore', function () {
    return view('admin.admin-backup&restore');
});

Route::get('/admin-dashboard', function () {
    return view('admin.admin-dashboard');
});

Route::get('/admin-historylogs', function () {
    return view('admin.admin-historylogs');
});

Route::get('/admin-reports', function () {
    return view('admin.admin-reports');
});

Route::get('/admin-dservice', function () {
    return view('admin.admin-dservice');
});

Route::get('/admin-therapist', function () {
    return view('admin.admin-therapist');
});

Route::get('/recent-actions', function () {
    return view('appointments.recent-actions');
});

Route::get('upcoming', function () {
    return view('appointments.upcoming');
});

Route::post('/edit-profile', [MainController::class, 'editProfile'])->name('edit-profile.store');
Route::post('/edit-name', [MainController::class, 'editname'])->name('edit-name.store');
Route::post('/edit-gender', [MainController::class, 'editgender'])->name('edit-gender.store');
Route::post('/edit-phone', [MainController::class, 'editphone'])->name('edit-phone.store');
Route::post('/edit-email', [MainController::class, 'editemail'])->name('edit-email.store');
Route::put('/update-password', [MainController::class, 'updatePassword'])->name('update-password');
Route::post('/appointment/store-home', [AppointmentController::class, 'storeHome'])->name('appointment.store.home');
Route::post('/appointment/store-hotel', [AppointmentController::class, 'storeHotel'])->name('appointment.store.hotel');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

