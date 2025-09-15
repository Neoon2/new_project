<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
})->name('homepage');

Route::get('/service', [UserController::class, 'showService'])->name('show.service');
Route::get('/aboutus', [UserController::class, 'showAboutUs'])->name('show.aboutus');
Route::get('/whyus', [UserController::class, 'showWhyUs'])->name('show.whyus');
Route::get('/branches', [UserController::class, 'showBranches'])->name('show.branches');

Route::get('/user-homepage', [UserController::class, 'showHomepage'])->name('user.homepage');

Route::get('/user-services', function () {
    return view('user-Page.user-services');
})->name('user.services');

Route::get('/user-whyus', function () {
    return view('user-Page.user-whyus');
})->name('user.whyus');

Route::get('/user-aboutus', function () {
    return view('user-Page.user-aboutus');
})->name('user.aboutus');

Route::get('/user-branches', function () {
    return view('user-Page.user-branches');
})->name('user.branches');
Route::get('/user-profile', [UserController::class, 'showProfile'])->name('user.profile');

Route::get('/user-editprofile', function () {
    return view('user-Page.user-editprofile');
});

// Admin authentication routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

// Admin routes - protected by admin middleware
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/appointment', [AdminController::class, 'showAppointment'])->name('admin.appointment');

    Route::get('/chatbot', function () {
        return view('admin.admin-chatbot');
    })->name('admin.chatbot');

    Route::get('/dashboard', [AdminController::class, 'showDashboard'])->name('admin.dashboard');

    Route::get('/activitylogs', function () {
        return view('admin.admin-activitylogs');
    })->name('admin.activitylogs');

    Route::get('/reports', [AdminController::class, 'showAnalytics'])->name('admin.reports');

    Route::get('/service', function () {
        return view('admin.admin-dservice');
    })->name('admin.service');

    Route::get('/therapist', function () {
        return view('admin.admin-therapist');
    })->name('admin.therapist');
    
    Route::get('/reports/chart-data', [AdminController::class, 'getChartData'])->name('admin.reports.chart-data');
    Route::get('/reports/services-data', [AdminController::class, 'getServicesData'])->name('admin.reports.services-data');
    Route::get('/dashboard/weekly-appointments', [AdminController::class, 'getWeeklyAppointmentData'])->name('admin.dashboard.weekly-appointments');
    
    // Appointment status update route
    Route::put('/appointments/{appointment}/status', [AdminController::class, 'updateAppointmentStatus'])->name('admin.appointments.update-status');
    
    // FAQ API routes
    Route::get('/faqs', [FaqController::class, 'adminIndex'])->name('admin.faqs.index');
    Route::post('/faqs', [FaqController::class, 'store'])->name('admin.faqs.store');
    Route::get('/faqs/{faq}', [FaqController::class, 'show'])->name('admin.faqs.show');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('admin.faqs.update');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('admin.faqs.destroy');
    Route::patch('/faqs/{faq}/toggle-status', [FaqController::class, 'toggleStatus'])->name('admin.faqs.toggle-status');
    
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

Route::get('/user-pampanga', function () {
    return view('list1.user-pampanga');
});

Route::get('/user-sanrafael', function () {
    return view('list1.user-sanrafael');
});

Route::get('/user-baguio', function () {
    return view('list1.user-baguio');
});

Route::get('/user-tagaytay', function () {
    return view('list1.user-tagaytay');
});

Route::get('/user-bataan', function () {
    return view('list1.user-bataan');
});

Route::get('/user-tarlac', function () {
    return view('list1.user-tarlac');
});

Route::get('/user-launion', function () {
    return view('list1.user-launion');
});

Route::get('/user-vigan', function () {
    return view('list1.user-vigan');
});

Route::get('/user-dagupan', function () {
    return view('list1.user-dagupan');
});

Route::get('/user-makati-mandaluyong', function () {
    return view('list1.user-makati-mandaluyong');
});

Route::get('/user-batangas', function () {
    return view('list1.user-batangas');
});

Route::get('/user-laoag', function () {
    return view('list1.user-laoag');
});

Route::get('/user-olongapo', function () {
    return view('list1.user-olongapo');
});

Route::get('/user-malolos', function () {
    return view('list1.user-malolos');
});

// Privacy Policy route
Route::get('/user.privacy-policy', function () {
    return view('user-Page.privacy-policy');
})->name('privacy.policy');

Route::get('/user.terms-conditions', function () {
    return view('user-Page.terms-conditions');
})->name('terms.conditions');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy.policy');

Route::get('/terms-conditions', function () {
    return view('terms-conditions');
})->name('terms.conditions');

// Public FAQ API routes (for customer chatbot)
Route::get('/api/faqs', [FaqController::class, 'index'])->name('api.faqs.index');

require __DIR__.'/auth.php';
