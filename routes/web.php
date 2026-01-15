<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\IntakeFormsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CheckoutPaymentController;
use App\Http\Controllers\Auth\PatientAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Webhooks\WebhookController;
use App\Http\Controllers\Webhooks\CustomWebhookController;
use App\Http\Controllers\Webhooks\Stripe\StripeWebhookController;
use App\Http\Controllers\Webhooks\MDI\WebhookController as MDIWebhookController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\DoseController;
use App\Http\Controllers\UsageFrequencyController;
use App\Http\Controllers\SupplyOptionsController;
use App\Http\Controllers\AppSettingsController;
use App\Http\Controllers\BlogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Broadcast::routes();

Route::get('/', [WebController::class, 'index'])->name('web.index');
Route::get('/about-us', [WebController::class, 'aboutUS'])->name('web.aboutUS');
Route::get('/faq', [WebController::class, 'faq'])->name('web.faq');
Route::get('/contact-us', [WebController::class, 'contactUS'])->name('web.contactUS');

Route::get('/telehealth-consent', [WebController::class, 'telehealthConsent'])->name('web.telehealth-consent');
Route::get('/disclamer', [WebController::class, 'disclamer'])->name('web.disclamer');
Route::get('/terms-and-conditions', [WebController::class, 'termsAndConditions'])->name('web.terms-and-conditions');
Route::get('/privacy-policy', [WebController::class, 'privacyPolicy'])->name('web.privacy-policy');

Route::get('for-men', [WebController::class, 'ForMen'])->name('web.for-men');
Route::get('for-women', [WebController::class, 'ForWomen'])->name('web.for-women');

Route::get('treatments', [WebController::class, 'allTreatments'])->name('web.treatments');
Route::get('treatments/{treatmentSlug}', [WebController::class, 'treatmentsBySlug'])->name('web.treatments.by-slug');

Route::get('medicine/{slug}', [WebController::class, 'showMedicineByTreatmentAndMedicineSlug'])->name('web.treatments.medicine');

Route::get('blogs', [WebController::class, 'allBlogs'])->name('web.blogs');
Route::get('blogs/{blogSlug}', [WebController::class, 'blogBySlug'])->name('web.blogs.by-slug');

Route::get('checkout/payment', [CheckoutPaymentController::class, 'index'])->name('checkout.payment');
Route::post('checkout/payment/payment/pay', [CheckoutPaymentController::class, 'pay'])->name('checkout.payment.pay');
Route::post('checkout/payment/payment/capture', [CheckoutPaymentController::class, 'capture'])->name('checkout.payment.capture');
Route::get('intake-forms/{token}', [IntakeFormsController::class, 'intakeForm'])->name('intake-forms');
Route::any('webhook/mdi', [MDIWebhookController::class, 'handle']);
Route::any('webhook/stripe', [StripeWebhookController::class, 'handle']);
Route::post('/webhook/custom', [CustomWebhookController::class, 'handle']);

// adding forget password link
Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

// patient routes
Route::prefix('patient')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('login', [PatientAuthController::class, 'showLoginForm'])->name('patient.login');
        Route::post('login', [PatientAuthController::class, 'login'])->name('patient.postlogin');
        Route::get('register', [PatientAuthController::class, 'showRegisterForm'])->name('patient.register');
        Route::get('two-factor-authentication', [PatientAuthController::class, 'show2FactorForm'])->name('patient.two-factor-authentication');
        Route::get('email-verify', [PatientAuthController::class, 'showEmailVerifyForm'])->name('patient.email-verify');
        Route::get('reset-password', [PatientAuthController::class, 'showResetPasswordForm'])->name('patient.reset-password');
        Route::get('confirm-password', [PatientAuthController::class, 'showConfirmPasswordForm'])->name('patient.confirm-password');
        Route::post('logout', [PatientAuthController::class, 'logout'])->name('patient.logout');
        Route::get('patient/one-time-login/profile', [PatientController::class, 'completeProfile'])->name('patient.complete-profile');
    });
});

// admin auth routes
Route::prefix('admin')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('postlogin');
        Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
        Route::get('two-factor-authentication', [AuthController::class, 'show2FactorForm'])->name('two-factor-authentication');
        Route::post('two-factor-auth', [AuthController::class, 'twoFactorAuth'])->name('two-factor-auth');
        Route::get('email-verify', [AuthController::class, 'showEmailVerifyForm'])->name('email-verify');
        Route::get('reset-password', [AuthController::class, 'showResetPasswordForm'])->name('reset-password');
        Route::get('confirm-password', [AuthController::class, 'showConfirmPasswordForm'])->name('confirm-password');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::prefix('common')->group(function () {
            // email existence
            Route::get('check-email-exists/{id?}', [CommonController::class, 'checkEmailExists'])->name('common.check-email-exists');
        });
    });
});

// protected routes for admin and patient
Route::middleware('auth')->group(function () {
    // protected routes for admin and patient
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('home');

        Route::get('/change-password', [HomeController::class, 'changePassword'])->name('change-password');
        Route::post('/change-password', [HomeController::class, 'updatePassword'])->name('update-password');

        Route::prefix('accounts')->group(function () {
            Route::prefix('patient')->group(function () {
                Route::get('/', [PatientController::class, 'index'])->name('accounts.patient');
                Route::get('/create', [PatientController::class, 'create'])->name('accounts.patient.create');
                Route::post('/store', [PatientController::class, 'store'])->name('accounts.patient.store');
                Route::get('/edit/{patient}', [PatientController::class, 'edit'])->name('accounts.patient.edit');
                Route::post('/edit/{patient}/update', [PatientController::class, 'update'])->name('accounts.patient.update');
                Route::get('/delete/{patient}', [PatientController::class, 'delete'])->name('accounts.patient.delete');
            });

            Route::prefix('admin')->group(function () {
                Route::get('/', [AdminController::class, 'index'])->name('accounts.admin');
                Route::get('/create', [AdminController::class, 'create'])->name('accounts.admin.create');
                Route::post('/store', [AdminController::class, 'store'])->name('accounts.admin.store');
                Route::get('/edit/{user}', [AdminController::class, 'edit'])->name('accounts.admin.edit');
                Route::post('/edit/{user}/update', [AdminController::class, 'update'])->name('accounts.admin.update');
                Route::get('/delete/{user}', [AdminController::class, 'delete'])->name('accounts.admin.delete');
            });
        });

        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('order');
            Route::get('/active-order', [OrderController::class, 'ActiveOrder'])->name('active.order');
            Route::get('/pending-order', [OrderController::class, 'pendingOrders'])->name('order.pending');
            Route::get('/cancelled-order', [OrderController::class, 'cancelledOrders'])->name('order.cancelled');
            Route::get('/create', [OrderController::class, 'create'])->name('order.create');
            Route::post('/store', [OrderController::class, 'store'])->name('order.store');
            Route::get('/edit/{user}', [OrderController::class, 'edit'])->name('order.edit');
            Route::get('/view/{order}', [OrderController::class, 'show'])->name('order.view');
            Route::post('/edit/{user}/update', [OrderController::class, 'update'])->name('order.update');
            Route::get('/delete/{user}', [OrderController::class, 'delete'])->name('order.delete');
            // update address
            Route::post('/update-address', [OrderController::class, 'updateAddress'])->name('order.update-address');
            Route::post('/order/toggle-status', [OrderController::class, 'toggleOrderStatus'])->name('order.toggle-status');
            Route::post('/order/toggle-cancel-status', [OrderController::class, 'toggleOrderCancelStatus'])->name('order.toggle-cancel-status');
            Route::post('/order/update/shipment-date', [OrderController::class, 'updateShipmentDate'])->name('order.update.shipment-date');
        });

        Route::prefix('transactions')->group(function () {
            Route::get('/', [TransactionController::class, 'index'])->name('transaction');
        });

        Route::prefix('webhooks')->group(function () {
            Route::get('/{provider}/{menu}', [WebhookController::class, 'index'])->name('webhooks.index');
        });
        
        Route::prefix('chats')->group(function () {
            Route::get('/', [ChatController::class, 'index'])->name('chats.view');
            Route::delete('/{chatId}', [ChatController::class, 'delete'])->name('chats.delete');
            Route::get('/filter', [ChatController::class, 'filterChats'])->name('chats.filter');
            
            Route::prefix('messages')->group(function () {
                Route::get('/{chatId}', [ChatController::class, 'messages'])->name('chats.messages');
                Route::post('/send', [ChatController::class, 'send'])->name('chats.messages.send');
            });
        });

        Route::prefix('treatments')->as('treatments.')->group(function () {
            Route::get('/', [TreatmentController::class, 'index'])->name('index');
			Route::get('/create', [TreatmentController::class, 'create'])->name('create');
			Route::post('/store', [TreatmentController::class, 'store'])->name('store');
			Route::get('/edit/{treatmentId}', [TreatmentController::class, 'edit'])->name('edit');
			Route::post('/update/{treatmentId}', [TreatmentController::class, 'update'])->name('update');
			Route::get('/delete/{treatmentId}', [TreatmentController::class, 'destroy'])->name('delete');
            Route::get('/export', [TreatmentController::class, 'export'])->name('export');
        });

        Route::prefix('medications')->as('medications.')->group(function () {
            Route::get('/', [MedicationController::class, 'index'])->name('index');
			Route::get('/create', [MedicationController::class, 'create'])->name('create');
			Route::post('/store', [MedicationController::class, 'store'])->name('store');
			Route::get('/edit/{medicationId}', [MedicationController::class, 'edit'])->name('edit');
			Route::post('/update/{medicationId}', [MedicationController::class, 'update'])->name('update');
			Route::get('/delete/{medicationId}', [MedicationController::class, 'destroy'])->name('delete');
            Route::get('/export', [MedicationController::class, 'export'])->name('export');
        });

        Route::prefix('doses')->as('doses.')->group(function () {
            Route::get('/', [DoseController::class, 'index'])->name('index');
			Route::get('/create', [DoseController::class, 'create'])->name('create');
			Route::post('/store', [DoseController::class, 'store'])->name('store');
			Route::get('/edit/{doseId}', [DoseController::class, 'edit'])->name('edit');
			Route::post('/update/{doseId}', [DoseController::class, 'update'])->name('update');
			Route::get('/delete/{doseId}', [DoseController::class, 'destroy'])->name('delete');
            Route::get('/dropdown/{medicineId}', [DoseController::class, 'getDropDownValues'])->name('getDropDownValues');
            Route::get('/export', [DoseController::class, 'export'])->name('export');
        });

        Route::prefix('usage-frequencies')->as('usageFrequencies.')->group(function () {
            Route::get('/', [UsageFrequencyController::class, 'index'])->name('index');
			Route::get('/create', [UsageFrequencyController::class, 'create'])->name('create');
			Route::post('/store', [UsageFrequencyController::class, 'store'])->name('store');
			Route::get('/edit/{usageFrequencyId}', [UsageFrequencyController::class, 'edit'])->name('edit');
			Route::post('/update/{usageFrequencyId}', [UsageFrequencyController::class, 'update'])->name('update');
			Route::get('/delete/{usageFrequencyId}', [UsageFrequencyController::class, 'destroy'])->name('delete');
            Route::get('/dropdown/{doseId}', [UsageFrequencyController::class, 'getDropDownValues'])->name('getDropDownValues');
            Route::get('/export', [UsageFrequencyController::class, 'export'])->name('export');
        });
        
        Route::prefix('supply-options')->as('supplyOptions.')->group(function () {
            Route::get('/', [SupplyOptionsController::class, 'index'])->name('index');
			Route::get('/create', [SupplyOptionsController::class, 'create'])->name('create');
			Route::post('/store', [SupplyOptionsController::class, 'store'])->name('store');
			Route::get('/edit/{supplyOptionId}', [SupplyOptionsController::class, 'edit'])->name('edit');
			Route::post('/update/{supplyOptionId}', [SupplyOptionsController::class, 'update'])->name('update');
			Route::get('/delete/{supplyOptionId}', [SupplyOptionsController::class, 'destroy'])->name('delete');
            Route::get('/export', [SupplyOptionsController::class, 'export'])->name('export');
        });

        Route::prefix('settings/app')->as('appSettings.')->group(function () {
            Route::get('/', [AppSettingsController::class, 'index'])->name('index');
			Route::post('/update', [AppSettingsController::class, 'update'])->name('update');
        });

        Route::prefix('blogs')->as('blogs.')->group(function () {
            Route::get('/', [BlogController::class, 'index'])->name('index');
			Route::get('/create', [BlogController::class, 'create'])->name('create');
			Route::post('/store', [BlogController::class, 'store'])->name('store');
			Route::get('/edit/{blogId}', [BlogController::class, 'edit'])->name('edit');
			Route::post('/update/{blogId}', [BlogController::class, 'update'])->name('update');
			Route::get('/delete/{blogId}', [BlogController::class, 'destroy'])->name('delete');
            Route::get('/export', [BlogController::class, 'export'])->name('export');
        });
    });
});

// index
Route::get('/queue', [QueueController::class, 'index'])->name('email-service-handling');
Route::get('/queue/status', [QueueController::class, 'checkQueueStatus'])->name('queue.status');
Route::post('/queue/control', [QueueController::class, 'controlQueue'])->name('queue.control');

Route::get('email/temp/{path}', function($path){
    // check if view exists
    $viewPath = 'vendor.notifications.templates.' . str_replace('/', '.', $path);

    if(view()->exists($viewPath)){
        return view($viewPath, request()->all());
    }
})->where('path', '.*');