<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TherapistController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('menu');
})->name('homepage')->middleware('guest');

Route::view('/menu', 'menu')->name('menu')->middleware('guest');

Route::get('/service', [ServiceController::class, 'servicePage'])->name('show.service')->middleware('guest');
Route::get('/aboutus', [UserController::class, 'showAboutUs'])->name('show.aboutus')->middleware('guest');
Route::get('/whyus', [UserController::class, 'showWhyUs'])->name('show.whyus')->middleware('guest');
Route::get('/branches', [UserController::class, 'showBranches'])->name('show.branches')->middleware('guest');

Route::get('/user-homepage', [UserController::class, 'showHomepage'])->name('user.homepage')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-services', [ServiceController::class, 'userServices'])->name('user.services')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-whyus', function () {
    return view('user-Page.user-whyus');
})->name('user.whyus')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-aboutus', function () {
    return view('user-Page.user-aboutus');
})->name('user.aboutus')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-branches', function () {
    return view('user-Page.user-branches');
})->name('user.branches')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);
Route::get('/user-profile', [UserController::class, 'showProfile'])->name('user.profile')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-editprofile', function () {
    return view('user-Page.user-editprofile');
})->name('user.editprofile')->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

// Public FAQ page
Route::get('/faq', [FaqController::class, 'showFaqPage'])->name('faq');

// Admin logout route (admin login now handled by main login modal)
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin routes - protected by admin middleware
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/appointment', [AdminController::class, 'showAppointment'])->name('admin.appointment');

    Route::get('/chatbot', function () {
        return view('admin.admin-chatbot');
    })->name('admin.chatbot');

    Route::get('/dashboard', [AdminController::class, 'showDashboard'])->name('admin.dashboard');

    Route::get('/activitylogs', [ActivityLogController::class, 'index'])->name('admin.activitylogs');
    Route::get('/activitylogs/{activityLog}', [ActivityLogController::class, 'show'])->name('admin.activitylogs.show');
    Route::delete('/activitylogs/{activityLog}', [ActivityLogController::class, 'destroy'])->name('admin.activitylogs.destroy');
    Route::post('/activitylogs/clear', [ActivityLogController::class, 'clear'])->name('admin.activitylogs.clear');

    Route::get('/reports', [AdminController::class, 'showAnalytics'])->name('admin.reports');

    // Route::get('/service', [ServiceController::class, 'index'])->name('admin.service'); // Replaced by /services route

    // Therapist management routes
    Route::get('/therapist', [App\Http\Controllers\TherapistController::class, 'index'])->name('admin.therapist');
    Route::post('/therapists', [App\Http\Controllers\TherapistController::class, 'store'])->name('admin.therapists.store');
    Route::get('/therapists/{therapist}', [App\Http\Controllers\TherapistController::class, 'show'])->name('admin.therapists.show');
    Route::put('/therapists/{therapist}', [App\Http\Controllers\TherapistController::class, 'update'])->name('admin.therapists.update');
    Route::delete('/therapists/{therapist}', [App\Http\Controllers\TherapistController::class, 'destroy'])->name('admin.therapists.destroy');
    Route::post('/therapists/{therapist}/toggle', [App\Http\Controllers\TherapistController::class, 'toggleStatus'])->name('admin.therapists.toggle');
    
    // Therapist API routes
    Route::get('/api/therapists', [TherapistController::class, 'getTherapists'])->name('admin.api.therapists');
    Route::get('/api/therapists/filtered', [TherapistController::class, 'getFilteredTherapists'])->name('admin.api.therapists.filtered');
    
    Route::get('/reports/chart-data', [AdminController::class, 'getChartData'])->name('admin.reports.chart-data');
    Route::get('/reports/services-data', [AdminController::class, 'getServicesData'])->name('admin.reports.services-data');
    Route::get('/dashboard/weekly-appointments', [AdminController::class, 'getWeeklyAppointmentData'])->name('admin.dashboard.weekly-appointments');
    Route::get('/dashboard/services-data', [AdminController::class, 'getDashboardServicesData'])->name('admin.dashboard.services-data');
    Route::get('/admin/dashboard/therapist-quota', [AdminController::class, 'getTodayTherapistQuota'])->name('admin.dashboard.therapist-quota');
    Route::get('/admin/dashboard/weekly-data', [AdminController::class, 'getWeeklyAppointmentData'])->name('admin.dashboard.weekly-data');
    
    // Appointment status update route
    Route::put('/appointments/{appointment}/status', [AdminController::class, 'updateAppointmentStatus'])->name('admin.appointments.update-status');
    
    // FAQ API routes
    Route::get('/faqs', [FaqController::class, 'adminIndex'])->name('admin.faqs.index');
    Route::post('/faqs', [FaqController::class, 'store'])->name('admin.faqs.store');
    Route::get('/faqs/{faq}', [FaqController::class, 'show'])->name('admin.faqs.show');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('admin.faqs.update');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('admin.faqs.destroy');
    Route::patch('/faqs/{faq}/toggle-status', [FaqController::class, 'toggleStatus'])->name('admin.faqs.toggle-status');
    
    // Service management routes
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/api/popular-services', [ServiceController::class, 'getPopularServices'])->name('admin.api.popular-services');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');
    Route::post('/services/{service}/toggle', [ServiceController::class, 'toggleVisibility'])->name('admin.services.toggle');
    
    // User management routes
    Route::get('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [App\Http\Controllers\Admin\UserManagementController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('admin.users.show');
    Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\UserManagementController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('admin.users.destroy');
    Route::post('/users/{user}/restore', [App\Http\Controllers\Admin\UserManagementController::class, 'restore'])->name('admin.users.restore');
    Route::delete('/users/{user}/force-delete', [App\Http\Controllers\Admin\UserManagementController::class, 'forceDelete'])->name('admin.users.force-delete');
    Route::post('/users/{user}/block', [App\Http\Controllers\Admin\UserManagementController::class, 'block'])->name('admin.users.block');
    Route::post('/users/{user}/unblock', [App\Http\Controllers\Admin\UserManagementController::class, 'unblock'])->name('admin.users.unblock');
    Route::post('/users/{user}/toggle-status', [App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    
    // Debug route for revenue calculation
    Route::get('/debug-revenue', function() {
        $appointments = \App\Models\Appointment::where('status', 'confirmed')->get();
        $debug = [];
        $totalRevenue = 0;
        
        foreach ($appointments as $appointment) {
            $servicePrice = 0;
            $serviceName = 'Unknown';
            
            if (is_numeric($appointment->service)) {
                $service = \App\Models\Service::find($appointment->service);
                if ($service) {
                    $servicePrice = $service->price;
                    $serviceName = $service->name;
                }
            } else {
                $service = \App\Models\Service::where('name', 'LIKE', '%' . $appointment->service . '%')->first();
                if ($service) {
                    $servicePrice = $service->price;
                    $serviceName = $service->name;
                } else {
                    $servicePrice = 1000;
                    $serviceName = $appointment->service . ' (fallback price)';
                }
            }
            
            // Calculate revenue with hourly surcharge for bookings > 2 hours
            $hours = $appointment->hours ?? 1;
            $revenue = $servicePrice;
            
            // Add ₱500 per hour for each hour exceeding 2 hours
            if ($hours > 2) {
                $extraHours = $hours - 2;
                $revenue += ($extraHours * 500);
            }
            $totalRevenue += $revenue;
            
            $debug[] = [
                'id' => $appointment->id,
                'service_field' => $appointment->service,
                'service_name' => $serviceName,
                'service_price' => $servicePrice,
                'revenue' => $revenue
            ];
        }
        
        return response()->json([
            'total_confirmed_appointments' => $appointments->count(),
            'total_revenue' => $totalRevenue,
            'appointments_breakdown' => $debug
        ]);
    });
});

// Public API routes for user pages (no authentication required)
Route::get('/api/therapists/branch/{branch?}', [TherapistController::class, 'getTherapistsByBranch'])->name('api.therapists.branch');

Route::post('/edit-profile', [MainController::class, 'editProfile'])->name('edit-profile.store');
Route::post('/edit-name', [MainController::class, 'editname'])->name('edit-name.store');
Route::post('/edit-gender', [MainController::class, 'editgender'])->name('edit-gender.store');
Route::post('/edit-phone', [MainController::class, 'editphone'])->name('edit-phone.store');
Route::post('/edit-email', [MainController::class, 'editemail'])->name('edit-email.store');
Route::put('/update-password', [MainController::class, 'updatePassword'])->name('update-password');
Route::post('/appointment/store-home', [AppointmentController::class, 'storeHome'])->name('appointment.store.home');
Route::post('/appointment/store-hotel', [AppointmentController::class, 'storeHotel'])->name('appointment.store.hotel');

Route::get('/appointment/{appointment}/accept', [AppointmentController::class, 'acceptAppointment'])->name('appointment.accept');
Route::get('/appointment/{appointment}/cancel', [AppointmentController::class, 'cancelAppointment'])->name('appointment.cancel');

// User booking management routes
Route::middleware('auth')->group(function () {
    Route::get('/booking/{id}/details', [AppointmentController::class, 'getBookingDetails'])->name('booking.details');
    Route::post('/booking/{id}/cancel', [AppointmentController::class, 'cancelBooking'])->name('booking.cancel');
    Route::post('/booking/{id}/reschedule', [AppointmentController::class, 'rescheduleBooking'])->name('booking.reschedule');
    Route::post('/booking/{id}/rebook', [AppointmentController::class, 'rebookAppointment'])->name('booking.rebook');
    Route::post('/booking/{id}/review', [AppointmentController::class, 'submitReview'])->name('booking.review');
});

Route::post('/admin/create-service', [AdminController::class, 'storeService'])->name('admin.create-service');
Route::get('/admin/create-service', function () {
    return view('admin.add-service');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/pampanga', function () {
    return view('list.pampanga');
})->middleware('guest');

Route::get('/sanrafael-baliuag', function () {
    return view('list.sanrafael-baliuag');
})->middleware('guest');

Route::get('/baguio', function () {
    return view('list.baguio');
})->middleware('guest');

Route::get('/tagaytay', function () {
    return view('list.tagaytay');
})->middleware('guest');

Route::get('/bataan', function () {
    return view('list.bataan');
})->middleware('guest');

Route::get('/tarlac', function () {
    return view('list.tarlac');
})->middleware('guest');

Route::get('/launion', function () {
    return view('list.launion');
})->middleware('guest');

Route::get('/vigan', function () {
    return view('list.vigan');
})->middleware('guest');

Route::get('/dagupan', function () {
    return view('list.dagupan');
})->middleware('guest');

Route::get('/makati-mandaluyong', function () {
    return view('list.makati-mandaluyong');
})->middleware('guest');

Route::get('/batangas', function () {
    return view('list.batangas');
})->middleware('guest');

Route::get('/laoag', function () {
    return view('list.laoag');
})->middleware('guest');

Route::get('/olongapo', function () {
    return view('list.olongapo');
})->middleware('guest');

Route::get('/malolos', function () {
    return view('list.malolos');
})->middleware('guest');

Route::get('/user-pampanga', function () {
    return view('list1.user-pampanga');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-sanrafael', function () {
    return view('list1.user-sanrafael');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-baguio', function () {
    return view('list1.user-baguio');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-tagaytay', function () {
    return view('list1.user-tagaytay');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-bataan', function () {
    return view('list1.user-bataan');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-tarlac', function () {
    return view('list1.user-tarlac');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-launion', function () {
    return view('list1.user-launion');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-vigan', function () {
    return view('list1.user-vigan');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-dagupan', function () {
    return view('list1.user-dagupan');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-makati', function () {
    return view('list1.user-makati');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-batangas', function () {
    return view('list1.user-batangas');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-laoag', function () {
    return view('list1.user-laoag');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-olongapo', function () {
    return view('list1.user-olongapo');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

Route::get('/user-malolos', function () {
    return view('list1.user-malolos');
})->middleware(['clear.otp', 'auth.redirect', 'no.admin']);

// Privacy Policy route
Route::get('/user.privacy-policy', function () {
    return view('user-Page.privacy-policy');
})->name('user.privacy-policy')->middleware(['auth.redirect', 'no.admin']);

Route::get('/user.terms-conditions', function () {
    return view('user-Page.terms-conditions');
})->name('user.terms-conditions')->middleware(['auth.redirect', 'no.admin']);

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->middleware('guest')->name('public.privacy-policy');

Route::get('/terms-conditions', function () {
    return view('terms-conditions');
})->middleware('guest')->name('public.terms-conditions');

// Public FAQ API routes (for customer chatbot)
Route::get('/api/faqs', [FaqController::class, 'index'])->name('api.faqs.index');

// Public API routes for branches and therapists
Route::get('/api/branches', [App\Http\Controllers\BranchController::class, 'getBranches'])->name('api.branches');
Route::get('/api/therapists/branch/{branch?}', [TherapistController::class, 'getTherapistsByBranch'])->name('api.therapists.branch');
Route::get('/api/services', [App\Http\Controllers\ServiceController::class, 'getServices'])->name('api.services');

require __DIR__.'/auth.php';
