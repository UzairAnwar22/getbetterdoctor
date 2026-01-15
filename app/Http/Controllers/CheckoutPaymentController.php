<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use App\Models\User;
use App\Models\Order;
use GuzzleHttp\Client;
use Stripe\Error\Card;
use App\Models\Patient;
use App\Models\Voucher;
use Stripe\StripeClient;
use App\Models\OrderDetail;
use App\Models\Transaction;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\PaymentLync;
use Illuminate\Support\Facades\DB;
use Stripe\Charge as StripeCharge;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Validator;
use App\Notifications\OrderCreateNotification;
use Stripe\PaymentIntent as StripePaymentIntent;
use Stripe\PaymentMethod as StripePaymentMethod;
use App\Services\MDI\Partners\Patient as MDIPatient;
use App\Services\MDI\Partners\Voucher as MDIVoucher;
use App\Services\PharmacyHub\PharmacyHub;

class CheckoutPaymentController extends Controller
{

    use ApiResponse;

    // public function index(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         'ques_id' => 'required',
    //         'pid' => 'required|in:' . implode(',', [
    //             'MED001',
    //             'MED002',
    //             'MED003',
    //             'MED004',
    //         ]),
    //         'currency' => 'required|string',
    //         'qty' => 'required|integer|min:1',
    //         'amount' => [
    //             'required',
    //             'regex:/^\d+(\.\d{1,2})?$/'
    //         ]
    //     ], [
    //         'ques_id.required' => 'The questionnaire ID is required.',
    //         'pid.required' => 'The product ID is required.',
    //         'pid.in' => 'The selected product ID is invalid.',
    //         'currency.required' => 'The currency is required.',
    //         'currency.string' => 'The currency must be a string.',
    //         'qty.required' => 'The quantity is required.',
    //         'qty.integer' => 'The quantity must be an integer.',
    //         'qty.min' => 'The quantity must be at least 1.',
    //         'amount.required' => 'The amount is required.',
    //         'amount.regex' => 'The amount must be a valid number or decimal with up to 2 decimal places.',
    //     ]);

    //     if ($validator->fails()) {
    //         session()->flash('error', $validator->errors()->first());
    //     }

    //     $products = [
    //         [
    //             'id' => 'MED001',
    //             'name' => '',
    //             'amount' => '',
    //             'currency' => ''
    //         ],
    //         [
    //             'id' => 'MED002',
    //             'name' => '',
    //             'amount' => '',
    //             'currency' => ''
    //         ],
    //         [
    //             'id' => 'MED003',
    //             'name' => '',
    //             'amount' => '',
    //             'currency' => ''
    //         ],
    //         [
    //             'id' => 'MED004',
    //             'name' => '',
    //             'amount' => '',
    //             'currency' => ''
    //         ],
    //     ];
    //     $pageAttributes = [
    //         'title' => 'Checkout'
    //     ];

    //     $product = $this->findProductById($request->input('pid', 'not-found'));

    //     if (!$product) {
    //         session()->flash('error', 'Product not found');
    //         abort(404);
    //     }

    //     $patient_id = $request->input('patient_id');
    //     $uid = $request->input('uid');

    //     $user = User::find($uid);
    //     if (!$user) {
    //         abort(404);
    //     }

    //     return view('checkout-payment', compact('pageAttributes', 'product', 'user'));
    // }


    // private function getAllProducts()
    // {
    //     $products = [
    //         [
    //             'id' => 'MED001',
    //             'name' => 'Sildenafil Tablets',
    //             'description' => 'Active ingredient in Viagra. Sildenafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).',
    //             'pricing' => [
    //                 'currency_prefix' => '$',
    //                 'currency' => 'USD',
    //                 'amount' => 4,
    //                 'unit' => 'per dose'
    //             ],
    //             'image' => 'https://cdn.prod.website-files.com/6606ce35128db37846d663ab/663cd43890cd231c8ecb0b21_SIldenafil%20Tablets%20Final.png',
    //             'link' => 'http://127.0.0.1:8000/checkout/payment?pid=MED001&currency=USD&amount=4&qty=1'
    //         ],
    //         [
    //             'id' => 'MED002',
    //             'name' => 'Tadalafil Tablets',
    //             'description' => 'Active ingredient in Cialis. Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).',
    //             'pricing' => [
    //                 'currency_prefix' => '$',
    //                 'currency' => 'USD',
    //                 'amount' => 3,
    //                 'unit' => 'per dose'
    //             ],
    //             'image' => 'https://cdn.prod.website-files.com/6606ce35128db37846d663ab/663cd4a7169db65c196f5ee9_Tadalifil%20Tablets%20Final.png',
    //             'link' => 'http://127.0.0.1:8000/checkout/payment?pid=MED002&currency=USD&amount=3&qty=1'
    //         ],
    //         [
    //             'id' => 'MED003',
    //             'name' => 'Fast Acting Sildenafil Troches',
    //             'description' => 'Active ingredient in Viagra. Sildenafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED). Troches work in as fast as 15 minutes and last 24 hours. No more planning ahead- Be spontaneous!',
    //             'pricing' => [
    //                 'currency_prefix' => '$',
    //                 'currency' => 'USD',
    //                 'amount' => 6,
    //                 'unit' => 'per dose'
    //             ],
    //             'image' => 'https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6644d1fb6cb8195cd30fa6ff_663ccc8fe4829e230eeb4b2a_Troche%20Full%20Final%20(1)-p-800.png',
    //             'link' => 'http://127.0.0.1:8000/checkout/payment?pid=MED003&currency=USD&amount=6&qty=1'
    //         ],
    //         [
    //             'id' => 'MED004',
    //             'name' => 'Fast Acting Tadalafil Troches',
    //             'description' => 'Active ingredient in Cialis. Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED). Troches work in as fast as 15 minutes and last 24 hours. No more planning ahead- Be spontaneous!',
    //             'pricing' => [
    //                 'currency_prefix' => '$',
    //                 'currency' => 'USD',
    //                 'amount' => 6,
    //                 'unit' => 'per dose'
    //             ],
    //             'image' => 'https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6644d1fb6cb8195cd30fa6ff_663ccc8fe4829e230eeb4b2a_Troche%20Full%20Final%20(1)-p-800.png',
    //             'link' => 'http://127.0.0.1:8000/checkout/payment?pid=MED004&currency=USD&amount=6&qty=1'
    //         ]
    //     ];


    //     return $products;
    // }

    // private function findProductById($id)
    // {
    //     $products = $this->getAllProducts();
    //     foreach ($products as $product) {
    //         if ($product['id'] == $id) {
    //             return $product;
    //         }
    //     }
    //     return null;
    // }

    // public function pay(Request $request)
    // {

    //     try {

    //         $validator = Validator::make($request->all(), [
    //             'ques_id' => 'required',
    //             'patient_id' => 'required',
    //             'uid' => 'required',
    //             'pid' => 'required|in:' . implode(',', [
    //                 'MED001',
    //                 'MED002',
    //                 'MED003',
    //                 'MED004',
    //             ]),
    //             'currency' => 'required|string',
    //             'qty' => 'required|integer|min:1',
    //             'amount' => [
    //                 'required',
    //                 'regex:/^\d+(\.\d{1,2})?$/'
    //             ],
    //             'address.address1' => 'required|string|max:255',
    //             'address.address2' => 'nullable|string|max:255',
    //             'address.city' => 'required|string|max:255',
    //             'address.state' => 'required|string|max:255',
    //             'address.zipcode' => 'required',
    //             'address.country' => 'required|string|size:2',
    //             'cardDetail.cardholdername' => 'required|string|max:255',
    //             'cardDetail.cardnumber' => 'required|digits:16|regex:/^\d{16}$/',
    //             'cardDetail.cardexpiry' => 'required|date_format:m/y|after_or_equal:' . date('m/y'),
    //             'cardDetail.cvc' => 'required|regex:/^\d{3,4}$/',
    //             'dosage' => 'required',
    //             'shipping_occurrence' => 'required',
    //         ], [
    //             'ques_id.required' => 'The questionnaire ID is required.',
    //             'patient_id.required' => 'The patient ID is required.',
    //             'uid.required' => 'The User ID is required.',
    //             'pid.required' => 'The product ID is required.',
    //             'pid.in' => 'The selected product ID is invalid.',
    //             'currency.required' => 'The currency is required.',
    //             'currency.string' => 'The currency must be a string.',
    //             'qty.required' => 'The quantity is required.',
    //             'qty.integer' => 'The quantity must be an integer.',
    //             'qty.min' => 'The quantity must be at least 1.',
    //             'amount.required' => 'The amount is required.',
    //             'amount.regex' => 'The amount must be a valid number or decimal with up to 2 decimal places.',

    //             'cardDetail.cardholdername.required' => 'Card holder name is required.',
    //             'cardDetail.cardholdername.string' => 'Card holder name must be a string.',
    //             'cardDetail.cardholdername.max' => 'Card holder name may not be greater than 255 characters.',
    //             'cardDetail.cardnumber.required' => 'Card number is required.',
    //             'cardDetail.cardnumber.digits' => 'Card number must be 16 digits.',
    //             'cardDetail.cardnumber.regex' => 'Card number format is invalid.',
    //             'cardDetail.cardexpiry.required' => 'Card expiry date is required.',
    //             'cardDetail.cardexpiry.date_format' => 'Card expiry date must be in the format mm/yy.',
    //             'cardDetail.cardexpiry.after_or_equal' => 'Card expiry date must be a future date.',
    //             'cardDetail.cvc.required' => 'CVC is required.',
    //             'cardDetail.cvc.regex' => 'The CVC must be either 3 or 4 digits.',

    //             'address.address1.required' => 'Address is required.',
    //             'address.address1.string' => 'Address must be a string.',
    //             'address.address1.max' => 'Address may not be greater than 255 characters.',
    //             'address.city.required' => 'City is required.',
    //             'address.city.string' => 'City must be a string.',
    //             'address.city.max' => 'City may not be greater than 255 characters.',
    //             'address.state.required' => 'State is required.',
    //             'address.state.string' => 'State must be a string.',
    //             'address.state.max' => 'State may not be greater than 255 characters.',
    //             'address.zipcode.required' => 'Zip code is required.',
    //             'address.country.required' => 'Country is required.',
    //             'address.country.string' => 'Country must be a string.',
    //             'address.country.size' => 'Country \':input\' is unknown. Try using a 2-character alphanumeric country code instead, such as \'US\', \'EG\', or \'GB\'. A full list of country codes is available at https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements',

    //             'dosage.required' => 'The dosage is required',
    //             'shipping_occurrence.required' => 'The shipping occurrence is required',

    //         ]);

    //         if ($validator->fails()) {
    //             return $this->error($validator->errors(), $validator->errors()->first(), 422);
    //         }

    //         $patient = Patient::where('patient_id', $request->input('patient_id'))->first();
    //         if (!$patient) {
    //             return $this->error([], 'Patient not found', 404);
    //         }

    //         // create voucher
    //         $mdiVoucher = new MDIVoucher;
    //         $mdiVoucher = $mdiVoucher->create([
    //             'ques_id' => $request->input('ques_id'),
    //             'patient_id' => $request->input('patient_id')
    //         ]);

    //         if (!$mdiVoucher['success']) {

    //             // Log::error('Faild to create Voucher', $mdiVoucher);
    //             return $this->exception($mdiVoucher['exception'], 'Something webt wrong please contact to admin');
    //         }

    //         $voucher = Voucher::create([
    //             'voucher_id' => $mdiVoucher['data']['id'],
    //             'patient_id' => $request->input('patient_id'),
    //         ]);

    //         $CardHolderName = $request->input('cardDetail.cardholdername');
    //         $CardNumber = $request->input('cardDetail.cardnumber');
    //         $cardExpiry = $request->input('cardDetail.cardexpiry');
    //         $expiryExplode = explode('/', preg_replace('/\s+/', '', $cardExpiry));
    //         if (count($expiryExplode) < 2) {
    //             return $this->error($request->all(), 'Invalid Expiry Date', 422);
    //         }
    //         $expiryMonth = $expiryExplode[0];
    //         $expiryYear = $expiryExplode[1];
    //         $CVC = $request->input('cardDetail.cvc');

    //         $address1 = $request->input('address.address1');
    //         $address2 = $request->input('address.address2');
    //         $City = $request->input('address.city');
    //         $State = $request->input('address.state');
    //         $ZipCode = $request->input('address.zipcode');
    //         $Country = $request->input('address.country');

    //         $product = $this->findProductById($request->input('pid'));

    //         if (!$product) {
    //             return $this->error([], 'Product not found', 404);
    //         }

    //         $amount = $product['pricing']['amount'] * $request->input('qty', 1);
    //         if ($amount == 0) {
    //             return $this->error([], 'Amount should be > 0', 400);
    //         }


    //         $payload = [
    //             'CreditCardInfo' => [
    //                 "CardHolderName" => $CardHolderName,
    //                 "ExpMonth" => $expiryMonth,
    //                 "ExpYear" => $expiryYear,
    //                 "CVC" => $CVC,
    //                 "CardNumber" => $CardNumber
    //             ],
    //             "Amount" => $amount,
    //             "StatementDescriptor" => $request->input('StatementDescriptor', ""),
    //             "Address" => $address1,
    //             "Address2" => $address2,
    //             "City" => $City,
    //             "State" => $State,
    //             "ZipCode" => $ZipCode,
    //             "Country" => $Country,
    //             "Company" => $request->input('Company', ""),
    //             "Email" => $request->input('Email', ""),
    //             "PatientName" => $CardHolderName
    //         ];

    //         $client = new Client(['verify' => false]);
    //         $response = $client->post('https://apisandbox.paymentlync.com/api/Transaction/Sale', [
    //             'headers' => [
    //                 'Authorization' => 'cABhAHkAbQBlAG4AdABsAHkAbgBjADoAVQBzAGUAcgBJAEQAPQAzADIANAA=',
    //                 'Content-Type' => 'application/json',
    //             ],
    //             'json' => $payload,
    //         ]);

    //         $responseBody = json_decode($response->getBody(), true);
    //         $response = $responseBody['Response'];

    //         $transaction = new Transaction();
    //         $transaction->transaction_id = $response['TransactionId'];
    //         $transaction->cardholder_name = $response['CardholderName'];
    //         $transaction->card_number_last4 = $response['Last4digit'];
    //         $transaction->card_type = $response['CardType'];
    //         $transaction->amount = $response['Amount'];
    //         $transaction->paymentlync_fee = $response['paymentlyncFee'];
    //         $transaction->funded_amount = $response['FundedAmount'];
    //         $transaction->transaction_type = $response['TransactionType'];
    //         $transaction->currency = $request->input('currency');
    //         $transaction->company = $request->input('Company', "");
    //         $transaction->email = $request->input('Email', "");
    //         $transaction->patient_name = '';
    //         $transaction->address = $response['Address'];
    //         $transaction->city = $response['City'];
    //         $transaction->state = $response['State'];
    //         $transaction->zip_code = $response['ZipCode'];
    //         $transaction->country = $response['Country'];
    //         $transaction->response = $response['Stripe'];
    //         $transaction->auth_code = $response['AuthCode'] ?? '';
    //         $transaction->status = $response['Status'];
    //         $transaction->status_message = $response['StatusMessage'];
    //         $transaction->save();

    //         // return success with iframe url
    //         if ($transaction->status) {

    //             $order = new Order;
    //             $order->user_id = $patient->user->id;
    //             $order->patient_id = $patient->patient_id;
    //             $order->voucher_id = $voucher->voucher_id;
    //             $order->data = $request->all();
    //             $order->tracking_number = Str::random(16);
    //             $order->trx_id = $transaction->transaction_id;
    //             $order->total_amount = $amount;
    //             $order->payment_date = now();
    //             $order->payment_status = $transaction->status;
    //             $order->payment_response = $response;
    //             $order->last_four_digit = $response['Last4digit'];
    //             $order->card_number = $CardNumber;
    //             $order->customer_name = $CardHolderName;
    //             $order->address1 = $address1;
    //             $order->address2 = $address2;
    //             $order->city = $City;
    //             $order->state = $State;
    //             $order->zip = $ZipCode;
    //             $order->country = $Country;
    //             $order->order_status = 'Pending';
    //             $order->dosage = $request->input('dosage');
    //             $order->shipping_occurrence = $request->input('shipping_occurrence');
    //             $order->save();

    //             return $this->success([
    //                 'transaction' => $transaction,
    //                 'voucher_id' => $voucher->voucher_id,
    //                 'order' => $order,
    //                 'redirect_url' => route('intake-forms', ['url' => 'https://getbetterdoctor.com/survey/survey-ED.php?token=' . $voucher->voucher_id])
    //             ], $responseBody['StatusMessage']);
    //         } else {

    //             return $this->error($transaction, $transaction->status_message, 401);
    //         }
    //     } catch (\Exception $e) {
    //         return $this->exception($e, $e->getMessage());
    //     }
    // }

    // public function sale(Request $request)
    // {

    //     try {
    //         return DB::transaction(function () use ($request) {
    //             $validator = Validator::make($request->all(), [
    //                 // Billing address
    //                 'billingAddress.address1' => 'required|string|max:55',
    //                 'billingAddress.city' => 'required|string|max:55',
    //                 'billingAddress.state' => 'required|string|max:2',
    //                 'billingAddress.zipcode' => 'required|string|max:10',
    //                 'billingAddress.country' => 'required|string|size:2',

    //                 // Shipping address
    //                 'shippingAddress.address1' => 'required|string|max:55',
    //                 'shippingAddress.city' => 'required|string|max:55',
    //                 'shippingAddress.state' => 'required|string|max:2',
    //                 'shippingAddress.zipcode' => 'required|string|max:10',
    //                 'shippingAddress.country' => 'required|string|size:2',

    //                 // Card details
    //                 'cardDetail.cardholdername' => 'required|string|max:55',
    //                 'cardDetail.cardnumber' => 'required|digits:16|regex:/^\d{16}$/',
    //                 'cardDetail.cardexpiry' => 'required|date_format:m/y|after_or_equal:' . date('m/y'),
    //                 'cardDetail.cvc' => 'required|regex:/^\d{3,4}$/',

    //                 // Customer details
    //                 'customerDetail.name' => 'required|string|max:55',
    //                 'customerDetail.email' => 'required|email|max:55',
    //                 'customerDetail.address.address1' => 'required|string|max:55',
    //                 'customerDetail.address.address2' => 'nullable|string|max:55',
    //                 'customerDetail.address.city' => 'required|string|max:55',
    //                 'customerDetail.address.state' => 'required|string|max:2',
    //                 'customerDetail.address.zip' => 'required',
    //                 'customerDetail.address.country' => 'required|string|size:2',
    //                 'customerDetail.patient_id' => 'required|string',

    //                 'md_ques_id' => 'required|string',

    //                 // Product details
    //                 'product.items.*.product_id' => 'required|integer',
    //                 'product.items.*.product_name' => 'required|string|max:125',
    //                 'product.items.*.product_form' => 'required|string',
    //                 'product.items.*.dose_id' => 'required|integer',
    //                 'product.items.*.dose' => 'required|string',
    //                 'product.items.*.frequency_times' => 'required|integer',
    //                 'product.items.*.frequency' => 'required|string',
    //                 'product.items.*.frequency_id' => 'required|integer',
    //                 'product.items.*.supply_id' => 'required|integer',
    //                 'product.items.*.no_of_months' => 'required|integer',
    //                 'product.items.*.shipping_frequency' => 'required|string',
    //                 'product.items.*.doctor_visit_charges' => 'required|regex:/^\d+(\.\d{1,2})?$/',
    //                 'product.items.*.doctor_visit_waived' => 'required|boolean',
    //                 'product.items.*.price' => 'required|numeric',
    //                 'product.items.*.amount' => 'required|numeric',
    //                 'product.items.*.sub_total' => 'required|regex:/^\d+(\.\d{1,2})?$/',
    //                 'product.items.*.net_amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
    //                 'product.amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
    //             ], [
    //                 // Custom error messages
    //                 'required' => 'The :attribute field is required.',
    //                 'max' => 'The :attribute may not be greater than :max characters.',
    //                 'size' => 'The :attribute must be exactly :size characters.',
    //                 'digits' => 'The :attribute must be :digits digits.',
    //                 'regex' => 'The :attribute format is invalid.',
    //                 'date_format' => 'The :attribute does not match the format :format.',
    //                 'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
    //                 'email' => 'The :attribute must be a valid email address.',
    //                 'integer' => 'The :attribute must be an integer.',
    //                 'boolean' => 'The :attribute field must be true or false.',
    //                 'numeric' => 'The :attribute must be a number.',
    //             ]);

    //             if ($validator->fails()) {
    //                 return $this->error($validator->errors(), $validator->errors()->first(), 422);
    //             }

    //             $patient = Patient::where('patient_id', $request->input('customerDetail.patient_id'))->first();
    //             if (!$patient) {
    //                 DB::rollBack();
    //                 return $this->error([], 'Patient not found', 404);
    //             }

    //             $CardHolderName = $request->input('cardDetail.cardholdername');
    //             $CardNumber = $request->input('cardDetail.cardnumber');
    //             $cardExpiry = $request->input('cardDetail.cardexpiry');
    //             $expiryExplode = explode('/', preg_replace('/\s+/', '', $cardExpiry));
    //             if (count($expiryExplode) < 2) {
    //                 return $this->error($request->all(), 'Invalid Expiry Date', 422);
    //             }
    //             $expiryMonth = $expiryExplode[0];
    //             $expiryYear = $expiryExplode[1];
    //             $CVC = $request->input('cardDetail.cvc');

    //             $billingAddress1 = $request->input('billingAddress.address1');
    //             $billingAddress2 = $request->input('billingAddress.address2');
    //             $billingCity = $request->input('billingAddress.city');
    //             $billingState = $request->input('billingAddress.state');
    //             $billingZipCode = $request->input('billingAddress.zipcode');
    //             $billingCountry = $request->input('billingAddress.country');

    //             $shippingAddress1 = $request->input('shippingAddress.address1');
    //             $shippingAddress2 = $request->input('shippingAddress.address2');
    //             $shippingCity = $request->input('shippingAddress.city');
    //             $shippingState = $request->input('shippingAddress.state');
    //             $shippingZipCode = $request->input('shippingAddress.zipcode');
    //             $shippingCountry = $request->input('shippingAddress.country');

    //             $totalAmount = $request->input('product.amount');

    //             $payload = [
    //                 'CreditCardInfo' => [
    //                     "CardHolderName" => $CardHolderName,
    //                     "ExpMonth" => $expiryMonth,
    //                     "ExpYear" => $expiryYear,
    //                     "CVC" => $CVC,
    //                     "CardNumber" => $CardNumber
    //                 ],
    //                 "Amount" => $totalAmount,
    //                 "StatementDescriptor" => '',
    //                 "Address" => $billingAddress1,
    //                 "Address2" => $billingAddress2,
    //                 "City" => $billingCity,
    //                 "State" => $billingState,
    //                 "ZipCode" => $billingZipCode,
    //                 "Country" => $billingCountry,
    //                 "Company" => '',
    //                 "Email" => $patient->user->email,
    //                 "CustomerName" => $CardHolderName
    //             ];

    //             $payment = new PaymentLync();
    //             $paymentResponse = $payment->authorize($payload);

    //             if(!isset($paymentResponse['Response'])){
    //                 return $this->error([
    //                     'trx_paylaod' => $payload,
    //                     'trx_response' => $paymentResponse
    //                 ], 'Transaction faild', 500);
    //             }

    //             // create voucher before transaction
    //             $mdiVoucher = new MDIVoucher;
    //             $mdiVoucher = $mdiVoucher->create([
    //                 'ques_id' => $request->input('md_ques_id'),
    //                 'patient_id' => $request->input('customerDetail.patient_id')
    //             ]);

    //             if (!$mdiVoucher['success']) {
    //                 return $this->error($mdiVoucher, 'Failed to create voucher on MDI. Please contat support or admin.');
    //             }

    //             $voucher = Voucher::create([
    //                 'voucher_id' => $mdiVoucher['data']['id'],
    //                 'patient_id' => $request->input('customerDetail.patient_id')
    //             ]);

    //             $response = $paymentResponse['Response'];

    //             $stripe = json_decode($response['Stripe'], true);

    //             $transaction = new Transaction();
    //             $transaction->user_id = $patient->user_id;
    //             $transaction->trx_id = $response['TransactionId'];
    //             $transaction->cardholder_name = $response['CardholderName'];
    //             $transaction->card_number_last4 = $response['Last4digit'];
    //             $transaction->card_type = $response['CardType'];
    //             $transaction->amount = $response['Amount'];
    //             $transaction->paymentlync_fee = $response['paymentlyncFee'] ?? 0;
    //             $transaction->funded_amount = $response['FundedAmount'];
    //             $transaction->transaction_type = $response['TransactionType'];
    //             $transaction->currency = $stripe['currency'] ?? '';
    //             $transaction->email = $patient->user->email;
    //             $transaction->address = $billingAddress1;
    //             $transaction->address2 = $billingAddress2;
    //             $transaction->city = $billingCity;
    //             $transaction->state = $billingState;
    //             $transaction->zipcode = $billingZipCode;
    //             $transaction->country = $billingCountry;
    //             $transaction->response = json_encode([$stripe]);
    //             $transaction->auth_code = $response['AuthCode'] ?? '';
    //             $transaction->status = $response['Status'];
    //             $transaction->status_message = $response['StatusMessage'];
    //             $transaction->customer_name = $response['CardholderName'];
    //             $transaction->save();

    //             if ($transaction->status) {
    //                 // create order
    //                 $order = new Order;
    //                 $order->user_id = $patient->user_id;
    //                 $order->patient_id = $patient->patient_id;
    //                 $order->voucher_id = $voucher->voucher_id;
    //                 $order->data = $request->input('product');
    //                 $order->order_no = 'ORD-' . time();
    //                 $order->tracking_number = 'TRK-' . time();
    //                 $order->refund_reason = '';
    //                 $order->refund_amount = '0.00';
    //                 $order->total_amount = $totalAmount;
    //                 $order->transaction_id = $transaction->id;
    //                 $order->trx_id = $response['TransactionId'];
    //                 $order->payment_date = now();
    //                 $order->payment_status = $response['Status'];
    //                 $order->payment_response = [$response];
    //                 $order->last_four_digit = $response['Last4digit'];
    //                 $order->card_number = $response['Last4digit'];
    //                 $order->customer_name = $response['CardholderName'];
    //                 $order->order_status = 'Pending';
    //                 $order->address = $shippingAddress1;
    //                 $order->address2 = $shippingAddress2;
    //                 $order->city = $shippingCity;
    //                 $order->state = $shippingState;
    //                 $order->zipcode = $shippingZipCode;
    //                 $order->country = $shippingCountry;
    //                 $order->save();

    //                 // create order detail
    //                 $products = $request->input('product.items');
    //                 foreach ($products as $product) {
    //                     $orderDetail = new OrderDetail();
    //                     $orderDetail->order_id = $order->id;
    //                     $orderDetail->medication_id = $product['product_id'];
    //                     $orderDetail->md_ques_id = $request->input('md_ques_id');
    //                     $orderDetail->product_name = $product['product_name'];
    //                     $orderDetail->product_form = $product['product_form'];
    //                     $orderDetail->dose_id = $product['dose_id'];
    //                     $orderDetail->dose = $product['dose'];
    //                     $orderDetail->frequency_times = $product['frequency_times'];
    //                     $orderDetail->frequency = $product['frequency'];
    //                     $orderDetail->frequency_id = $product['frequency_id'];
    //                     $orderDetail->supply_id = $product['supply_id'];
    //                     $orderDetail->no_of_months = $product['no_of_months'];
    //                     $orderDetail->shipping_frequency = $product['shipping_frequency'];
    //                     $orderDetail->doctor_visit_charges = $product['doctor_visit_charges'];
    //                     $orderDetail->doctor_visit_waived = $product['doctor_visit_waived'];
    //                     $orderDetail->price = $product['price'];
    //                     $orderDetail->amount = $product['amount'];
    //                     $orderDetail->sub_total = $product['sub_total'];
    //                     $orderDetail->net_amount = $product['net_amount'];
    //                     $orderDetail->save();
    //                 }
    //                 // send email here (if applicable)
    //                 $user = $patient->user;
    //                 DB::afterCommit(function () use ($user, $order, $request) {
    //                     $user->notify(new OrderCreateNotification($user, $order));
    //                 });

    //                 return $this->success([
    //                     'patient' => $patient,
    //                     'transaction' => $transaction,
    //                     'voucher' => $voucher,
    //                     'order' => $order->load('orderDetails'),
    //                     'redirect_url' => route('intake-forms', ['token' => $voucher->voucher_id])
    //                 ], 'Your order '.$order->order_no.' has been successfully placed, and your payment has been processed.');
    //             }

    //             return $this->error($transaction, $transaction->status_message, 401);
    //         });
    //     } catch (\Exception $e) {
    //         return $this->exception($e, $e->getMessage());
    //     }
    // }

    public function createOrder(Request $request){

        try {
            return DB::transaction(function () use ($request) {


                $validator = Validator::make($request->all(), [
                    // Billing address
                    'billingAddress.address1' => 'required|string|max:255',
                    'billingAddress.city' => 'required|string|max:255',
                    'billingAddress.state' => 'required|string|max:2',
                    'billingAddress.zipcode' => 'required|string|max:10',
                    'billingAddress.country' => 'required|string|size:2',

                    // Shipping address
                    'shippingAddress.address1' => 'required|string|max:255',
                    'shippingAddress.city' => 'required|string|max:255',
                    'shippingAddress.state' => 'required|string|max:2',
                    'shippingAddress.zipcode' => 'required|string|max:10',
                    'shippingAddress.country' => 'required|string|size:2',

                    // Customer details
                    'customerDetail.name' => 'required|string|max:255',
                    'customerDetail.email' => 'required|email|max:255',
                    'customerDetail.address.address1' => 'required|string|max:255',
                    'customerDetail.address.address2' => 'nullable|string|max:255',
                    'customerDetail.address.city' => 'required|string|max:255',
                    'customerDetail.address.state' => 'required|string|max:2',
                    'customerDetail.address.zip' => 'required',
                    'customerDetail.address.country' => 'required|string|size:2',
                    'customerDetail.patient_id' => 'required|string',

                    'md_ques_id' => 'required|string',

                    // Product details
                    'product.items.*.product_id' => 'required|integer',
                    'product.items.*.product_name' => 'required|string|max:255',
                    'product.items.*.product_form' => 'required|string|max:255',
                    'product.items.*.dose_id' => 'required|integer',
                    'product.items.*.dose' => 'required|string|max:255',
                    'product.items.*.frequency_times' => 'required|integer',
                    'product.items.*.frequency' => 'required|string|max:255',
                    'product.items.*.frequency_id' => 'required|integer',

                    'product.items.*.prescription' => 'required|array',
                    'product.items.*.prescription.compound_id' => 'required',
                    'product.items.*.prescription.type' => 'required',
                    'product.items.*.prescription.refill' => 'required',
                    'product.items.*.prescription.quantity' => 'required',
                    'product.items.*.prescription.direction' => 'required',

                    'product.items.*.supply_id' => 'required|integer',
                    'product.items.*.no_of_months' => 'required|integer',
                    'product.items.*.shipping_frequency' => 'required|string|max:255',
                    'product.items.*.doctor_visit_charges' => 'required|regex:/^\d+(\.\d{1,2})?$/',
                    'product.items.*.doctor_visit_waived' => 'required|boolean',
                    'product.items.*.price' => 'required|numeric',
                    'product.items.*.amount' => 'required|numeric',
                    'product.items.*.sub_total' => 'required|regex:/^\d+(\.\d{1,2})?$/',
                    'product.items.*.net_amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
                    'product.amount' => 'required|regex:/^\d+(\.\d{1,2})?$/',
                    // 'payment_intent_id' => 'required',
                    'payment_response' => 'required',
                ], [
                    // Custom error messages
                    'required' => 'The :attribute field is required.',
                    'max' => 'The :attribute may not be greater than :max characters.',
                    'size' => 'The :attribute must be exactly :size characters.',
                    'digits' => 'The :attribute must be :digits digits.',
                    'regex' => 'The :attribute format is invalid.',
                    'date_format' => 'The :attribute does not match the format :format.',
                    'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
                    'email' => 'The :attribute must be a valid email address.',
                    'integer' => 'The :attribute must be an integer.',
                    'boolean' => 'The :attribute field must be true or false.',
                    'numeric' => 'The :attribute must be a number.',
                    'array' => 'The :attribute must be a array.'
                ]);

                if ($validator->fails()) {
                    return $this->error($validator->errors(), $validator->errors()->first(), 422);
                }

                $patient = Patient::where('patient_id', $request->input('customerDetail.patient_id'))->first();
                if (!$patient) {
                    return $this->error([], 'Patient not found', 404);
                }

                // $payment_intent_id = $request->input('payment_intent_id');

                // $stripe = new StripeClient(config('services.stripe.secret')); //Stripe::setApiKey(config('services.stripe.secret'));
                // $paymentIntent = $stripe->paymentIntents->retrieve($payment_intent_id);

                // if($paymentIntent){

                    // $paymentIntent = $paymentIntent->toArray();
                    // $paymentMethod = $stripe->paymentMethods->retrieve($paymentIntent['payment_method'])->toArray();
                    // $charge = $stripe->charges->retrieve($paymentIntent['latest_charge'])->toArray();
                    // $customer = $stripe->customers->retrieve($paymentIntent['customer'])->toArray();
                    // $card = $paymentMethod['card'];

                    $billingAddress1 = $request->input('billingAddress.address1');
                    $billingAddress2 = $request->input('billingAddress.address2');
                    $billingCity = $request->input('billingAddress.city');
                    $billingState = $request->input('billingAddress.state');
                    $billingZipCode = $request->input('billingAddress.zipcode');
                    $billingCountry = $request->input('billingAddress.country');

                    $shippingAddress1 = $request->input('shippingAddress.address1');
                    $shippingAddress2 = $request->input('shippingAddress.address2');
                    $shippingCity = $request->input('shippingAddress.city');
                    $shippingState = $request->input('shippingAddress.state');
                    $shippingZipCode = $request->input('shippingAddress.zipcode');
                    $shippingCountry = $request->input('shippingAddress.country');

                    $totalAmount = $request->input('product.amount');

                    $prescription = $request->input('product.items.0.prescription');
                    $payment_response = $request->input('payment_response');

                    $mdiVoucher = new MDIVoucher;
                    $mdiVoucher = $mdiVoucher->create([
                        'ques_id' => $request->input('md_ques_id'),
                        'patient_id' => $request->input('customerDetail.patient_id'),
                        'prescription' => $prescription
                    ]);

                    if (!$mdiVoucher['success']) {
                        return $this->error($mdiVoucher, 'Failed to create voucher on MDI. Please contat support or admin.');
                    }

                    $voucher = Voucher::create([
                        'voucher_id' => $mdiVoucher['data']['id'],
                        'patient_id' => $request->input('customerDetail.patient_id')
                    ]);

                    // $payload = [
                    //     'OriginalPaymentID' => $payment_intent_id
                    // ];

                    // $payment = new PaymentLync();
                    // $paymentResponse = $payment->AddTransaction($payload);

                    // if(!isset($paymentResponse['Response'])){
                    //     return $this->error([
                    //         'trx_paylaod' => $payload,
                    //         'trx_response' => $paymentResponse
                    //     ], 'Failed to process the transaction. Please try again or contact support if the issue persists.', 500);
                    // }

                    $transaction = new Transaction();
                    $transaction->user_id = $patient->user_id;
                    $transaction->paymentlync_trx_id = null;
                    $transaction->paymentlync_trx_status = null;
                    $transaction->trx_id = $payment_response['transaction']['trxid'];
                    $transaction->cardholder_name = $payment_response['cardHolder']['name'];
                    $transaction->card_number_last4 = $payment_response['transaction']['last4'];
                    $transaction->card_type = $payment_response['transaction']['paymentMethod'];
                    $transaction->amount = $totalAmount;
                    $transaction->transaction_type = $payment_response['transaction']['transactionType'];
                    $transaction->currency = $payment_response['transaction']['currency'];
                    $transaction->email = $patient->user->email;
                    $transaction->address = $billingAddress1;
                    $transaction->address2 = $billingAddress2;
                    $transaction->city = $billingCity;
                    $transaction->state = $billingState;
                    $transaction->zipcode = $billingZipCode;
                    $transaction->country = $billingCountry;
                    $transaction->response = json_encode([
                        'payment_intent' => null,
                        'payment_method' => $payment_response['transaction']['paymentMethod'],
                        'charge' => $payment_response['transaction'],
                        'customer' => $payment_response['customer'],
                        'card' => $payment_response['cardHolder'],
                    ]);
                    $transaction->auth_code = null;
                    $transaction->status = $payment_response['transaction']['status']; // Assuming status 1 is success
                    $transaction->status_message = $payment_response['transaction']['status'] ? 'approved' : 'declined';
                    $transaction->customer_name = $payment_response['customer']['name'];
                    $transaction->save();


                    $order = new Order;
                    $order->user_id = $patient->user_id;
                    $order->patient_id = $patient->patient_id;
                    $order->voucher_id = $voucher->voucher_id;
                    $order->data = $request->input('product');
                    $order->order_no = 'ORD-' . time();
                    $order->refund_reason = '';
                    $order->refund_amount = '0.00';
                    $order->total_amount = $totalAmount;
                    $order->transaction_id = $transaction->id;
                    $order->trx_id = $payment_response['transaction']['trxid'];;
                    $order->payment_date = now();
                    $order->payment_status = $payment_response['transaction']['status'];
                    $order->payment_response = [$payment_response];
                    $order->last_four_digit = $payment_response['transaction']['last4'];
                    $order->card_number = $payment_response['transaction']['account'];
                    $order->customer_name = $payment_response['customer']['name'];
                    $order->order_status = 'Pending';
                    $order->address = $shippingAddress1;
                    $order->address2 = $shippingAddress2;
                    $order->city = $shippingCity;
                    $order->state = $shippingState;
                    $order->zipcode = $shippingZipCode;
                    $order->country = $shippingCountry;
                    $order->save();


                    $products = $request->input('product.items');
                    foreach ($products as $product) {
                        $orderDetail = new OrderDetail();
                        $orderDetail->order_id = $order->id;
                        $orderDetail->medication_id = $product['product_id'];
                        $orderDetail->md_ques_id = $request->input('md_ques_id');
                        $orderDetail->product_name = $product['product_name'];
                        $orderDetail->product_form = $product['product_form'];
                        $orderDetail->dose_id = $product['dose_id'];
                        $orderDetail->dose = $product['dose'];
                        $orderDetail->frequency_times = $product['frequency_times'];
                        $orderDetail->frequency = $product['frequency'];
                        $orderDetail->frequency_id = $product['frequency_id'];
                        $orderDetail->supply_id = $product['supply_id'];
                        $orderDetail->no_of_months = $product['no_of_months'];
                        $orderDetail->shipping_frequency = $product['shipping_frequency'];
                        $orderDetail->doctor_visit_charges = $product['doctor_visit_charges'];
                        $orderDetail->doctor_visit_waived = $product['doctor_visit_waived'];
                        $orderDetail->price = $product['price'];
                        $orderDetail->amount = $product['amount'];
                        $orderDetail->sub_total = $product['sub_total'];
                        $orderDetail->net_amount = $product['net_amount'];
                        $orderDetail->save();
                    }

                    // send email here (if applicable)
                    $user = $patient->user;
                    DB::afterCommit(function () use ($user, $order, $request) {
                        $user->notify(new OrderCreateNotification($user, $order));
                    });

                    return $this->success([
                        'patient' => $patient,
                        'transaction' => $transaction,
                        'voucher' => $voucher,
                        'order' => $order->load('orderDetails'),
                        'redirect_url' => route('intake-forms', ['token' => $voucher->voucher_id])
                    ], 'Your order '.$order->order_no.' has been successfully placed, and your payment has been processed.');

                // }
            });
        } catch(\Exception $e){
            return $this->exception($e, $e->getMessage());
        }

    }

    public function capture(Request $request)
    {
        try {
            // Validation with rules and custom messages
            $validator = Validator::make($request->all(), [
                'order_id' => 'required|exists:orders,id'
            ], [
                'required' => 'The :attribute is required',
                'exists' => 'This :attribute doesn\'t exist in our records'
            ]);

            // Check if validation fails
            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 422);
            }

            $orderId = $request->input('order_id');
            $order = Order::whereHas('transaction')->with('transaction')->find($orderId);

            if(!$order){
                return $this->error([], 'Order not found', 404);
            }

            $transaction = $order->transaction;
            $trxId = $transaction->trx_id;
            $stripe = new StripeClient(config('services.stripe.secret')); //Stripe::setApiKey(config('services.stripe.secret'));
            $paymentIntent = $stripe->paymentIntents->retrieve($trxId);
            if($paymentIntent){

                $paymentIntent = $paymentIntent->toArray();
                $paymentMethod = $stripe->paymentMethods->retrieve($paymentIntent['payment_method'])->toArray();
                $charge = $stripe->charges->retrieve($paymentIntent['latest_charge'])->toArray();
                $customer = $stripe->customers->retrieve($paymentIntent['customer'])->toArray();
                $card = $paymentMethod['card'];


                try{
                    $paymentIntentCapture = $stripe->paymentIntents->capture($trxId);

                    $payload = [
                        'TransactionId' => $transaction->paymentlync_trx_id,
                        'OriginalPaymentID' => $trxId
                    ];

                    $payment = new PaymentLync();
                    $paymentResponse = $payment->updateTransaction($payload);

                    $oldStripeResponse = json_decode($transaction->response, true);
                    $oldStripeResponse = $oldStripeResponse[0] ?? $oldStripeResponse;
                    $newStripeResponse = [$oldStripeResponse, $paymentIntent];
                    $transaction->response = json_encode($newStripeResponse);
                    $transaction->paymentlync_trx_status = 'CC Captured';
                    $transaction->auth_code = $charge['payment_intent'];
                    $transaction->status = 1;
                    $transaction->status_message = 'approved';
                    $transaction->is_captured  = true;
                    $transaction->save();

                    $order->payment_status = $transaction->status;
                    $newOrderPaymentResponse = [$order->payment_response, $transaction->response];
                    $order->payment_response = $newOrderPaymentResponse;
                    $order->order_status = 'Active';
                    $order->tracking_number = 'TRK-' . time();
                    $order->save();

                    return $this->success($order, 'Order Capture successfully with trx id ' . $transaction->trx_id);

                } catch (ApiErrorException $e){

                    $paymentIntentCapture = $e->getError()->toArray();

                    $transaction = $order->transaction;
                    $oldStripeResponse = json_decode($transaction->response, true);
                    $oldStripeResponse = $oldStripeResponse[0] ?? $oldStripeResponse;
                    $newStripeResponse = [$oldStripeResponse, $paymentIntentCapture];
                    $transaction->response = json_encode($newStripeResponse);
                    $transaction->status_message = 'declined - ' . $paymentIntentCapture['message'];
                    $transaction->save();

                    $order->payment_status = $transaction->status;
                    $newOrderPaymentResponse = [$order->payment_response, $transaction->response];
                    $order->payment_response = $newOrderPaymentResponse;
                    $order->save();

                    return $this->error($order, 'Faild to capture this order against trx id ' . $transaction->trx_id . '. Error: ' . $paymentIntentCapture['message'], 400);
                }
            }

            return $this->error($transaction, 'Paument intent not found agains this trx id ' . $transaction->trx_id, 400);

        } catch (\Exception $e) {
            return $this->exception($e, $e->getMessage());
        }
    }

    public function createPaymentIntent(Request $request)
    {
        try {
            // Validate request inputs
            $validated = $request->validate([
                'amount' => 'required|numeric|min:0.01',
                'currency' => 'required|string|size:3',
                'customer' => 'required|array',
                'customer.email' => 'required|string|max:55',
                'customer.name' => 'required|string|max:55'
            ]);

            // Convert amount to cents (smallest currency unit)
            $amountInCents = is_null($validated['amount'])
                ? 0
                : (string) intval(round(floatval($validated['amount']) * 100));

            try {
                // Set Stripe API key and create payment intent
                $stripe = new StripeClient(config('services.stripe.secret'));

                if($request->input('customer')){

                    // check if customer email exists in stripe
                    $customer = $request->input('customer');
                    $stripeCustomer = $stripe->customers->all(['limit' => 1, 'email' => $customer['email']]);
                    if(empty($stripeCustomer->data)){
                        $stripeCustomer = $stripe->customers->create([
                            'email' => $customer['email'],
                            'name' => $customer['name']
                        ]);

                        if($stripeCustomer){
                            $stripeCustomer = $stripeCustomer->toArray();
                        }

                    } else {
                        $stripeCustomer = $stripeCustomer->data[0]->toArray();
                    }
                }

                $accountId = env('STRIPE_ACC_ID');

                if (empty($accountId)) {
                    throw new \Exception('Stripe account ID is not set in the environment file.');
                }

                $payload = [
                    'amount' => $amountInCents,
                    'currency' => strtolower($validated['currency']),
                    'capture_method' => 'manual',
                    'setup_future_usage' => 'on_session',
                    'customer' => $stripeCustomer['id'],
                    'on_behalf_of' => $accountId,
                    'transfer_data' => [
                        'destination' => $accountId, // Connected account receiving the payment
                    ],
                ];

                // subha api add krni hai response save krny ki payment lync pr

                try {
                    $paymentIntent = $stripe->paymentIntents->create($payload);
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    // Log or return the error
                    return $this->exception($e, $e->getMessage());
                }

                if($paymentIntent){
                    return $this->success([
                        'ck' => $paymentIntent->client_secret, // Pass client secret to frontend
                        'pk' => config('services.stripe.key'), // Publishable key
                        'payment_intent_id' => $paymentIntent->id,
                    ], 201);
                }

                return $this->error([], 'Faild to create payment intent');

            } catch (\Stripe\Exception\ApiErrorException $e) {
                // Handle Stripe API errors
                return $this->exception($e, 'Error creating Stripe payment intent: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            // Handle validation and other general errors
            return $this->exception($e, 'Validation or processing error: ' . $e->getMessage());
        }
    }

}
