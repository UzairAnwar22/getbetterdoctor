<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\IntakeFormsController;
use App\Http\Controllers\MedicationFlowController;
use App\Http\Controllers\CheckoutPaymentController;
use App\Http\Controllers\Webhooks\MDI\WebhookController;
use App\Http\Controllers\Webhooks\Stripe\StripeWebhookController;
use App\Http\Controllers\Webhooks\CustomWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/webhook/mdi', [WebhookController::class, 'handle']);
Route::post('/webhook/stripe', [StripeWebhookController::class, 'handle']);
Route::post('/webhook/custom', [CustomWebhookController::class, 'handle']);

Route::post('account/exists', [AuthController::class, 'account_exists'])->name('account-exists');


Route::post('account/patient/login', [AuthController::class, 'login']);
Route::post('account/patient/register', [AuthController::class, 'patientRegister'])->name('account.patient.register');

Route::post('account/patient/complete-profile', [PatientController::class, 'updatePatientProfileAndCreatePatientOnMDI'])->name('api.patient.complete-profile');

Route::get('/medication/get-doses', [MedicationFlowController::class, 'getDoses'])->name('medication.get-doses');
Route::get('/medication/doses/get-usage-frequescies', [MedicationFlowController::class, 'getUsageFrequencies'])->name('medication.doses.get-usage-frequescies');
Route::get('/medication/doses/usage-frequencies/get-supply-options', [MedicationFlowController::class, 'getSupplyOptions'])->name('medication.doses.usage-frequencies.get-supply-options');
Route::post('checkout/payment/create-payment-intent', [CheckoutPaymentController::class, 'createPaymentIntent'])->name('checkout.payment.create-payment-intent');
Route::post('checkout/payment/sale', [CheckoutPaymentController::class, 'sale'])->name('checkout.payment.sale');
Route::post('checkout/create-order', [CheckoutPaymentController::class, 'createOrder'])->name('checkout.create-order');
Route::get('get-voucher', [IntakeFormsController::class, 'getVoucher'])->name('getVoucher');
Route::middleware('auth:api')->group(function(){

});
