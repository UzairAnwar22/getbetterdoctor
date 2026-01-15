<?php

namespace App\Http\Controllers;

use App\Models\Cases;
use App\Models\Order;
use App\Models\Voucher;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Services\PharmacyHub\PharmacyHub;
use Illuminate\Support\Facades\Validator;
use App\Notifications\CaseCreateNotification;
use App\Services\MDI\Partners\Cases as MDCases;
use App\Services\MDI\Partners\Voucher as MDVoucher;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class IntakeFormsController extends Controller
{
    use ApiResponse;

    public function intakeForm(Request $request, $token)
    {
        try {
            $pageAttributes = ['title' => 'Intake Forms'];
            $case = Cases::where('voucher_id', $token)->first();

            if ($case) {
                $case->load('voucher', 'patient.user');
            }

            return view('intake-forms', compact('pageAttributes', 'token', 'case'));
        } catch (\Exception $e) {
            Log::error('Error in intakeForm:', ['error' => $e->getMessage()]);
            return $this->error([], 'An error occurred while loading the intake form.', 500);
        }
    }

    public function getVoucher(Request $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $validator = Validator::make($request->all(), [
                    'voucher_id' => 'required|exists:vouchers,voucher_id',
                ], [
                    'voucher_id.required' => 'The voucher ID is required.',
                    'voucher_id.exists' => 'The specified voucher ID does not exist.',
                ]);

                if ($validator->fails()) {
                    return $this->error($validator->errors(), $validator->errors()->first(), 422);
                }

                $voucher_id = $request->input('voucher_id');
                $mdVoucher = new MDVoucher();
                $mdVoucher = $mdVoucher->get($voucher_id);

                if (isset($mdVoucher['success']) && $mdVoucher['success']) {
                    $data = $mdVoucher['data'];
                    $voucher = Voucher::where('voucher_id', $voucher_id)->first();

                    if (isset($data['case_id']) && !empty($data['case_id'])) {
                        $case = Cases::where('case_id', $data['case_id'])
                            ->where('patient_id', $data['patient']['patient_id'])
                            ->whereNull('voucher_id')->first();

                        if (!$case) {
                            $case = new Cases();
                            $case->case_no = 'CA-' . time();
                            $case->case_id = $data['case_id'];
                            $case->patient_id = $data['patient']['patient_id'];
                            $case->voucher_id = $voucher_id;
                            $case->created_at = now();
                            $case->updated_at = now();
                            $case->save();

                            $voucher->case_id = $data['case_id'];
                            $voucher->expires_at = $data['expires_at'];
                            $voucher->save();

                            $case->load('voucher', 'patient.user');

                            $user = optional($case->patient)->user;
                            if ($user) {
                                $user->notify(new CaseCreateNotification($user, $case));
                            }
                        } else if (empty($case->voucher_id)) {
                            $case->voucher_id = $data['id'];
                            $case->save();
                        }

                        // if(empty($case->pharmacy_hub_order)){
                        //     $this->handleOrderCreateOnPharmacyHubAfterCaseCreate($case);
                        // }

                        $voucher->load('case', 'patient.user');
                        return $this->success($voucher, 'Case found against this voucher');
                    } else {
                        return $this->error([], 'There is no case registered against this voucher.', 404);
                    }
                }

                return $this->error([], 'There is no voucher existing on MDI.', 404);
            });
        } catch (\Exception $e) {
            Log::error('Error in getVoucher:', ['error' => $e->getMessage()]);
            return $this->error([], 'An unexpected error occurred while processing the voucher.', 500);
        }
    }

    // Call PharmacyHub After Prescription Submitted ...
    private function handleOrderCreateOnPharmacyHubAfterCaseCreate($case)
{
    try {
        // Initialize PharmacyHub
        $pharmacyHub = new PharmacyHub();
        $patient = $case->patient;
        $voucher = $case->voucher;
        $patientUser = $patient->user;

        // Fetch related order
        $order = Order::where('patient_id', $patient->patient_id)
            ->where('voucher_id', $voucher->voucher_id)
            ->where('user_id', $patient->user_id)
            ->first();

        if (!$order) {
            throw new \Exception("Order not found for patient_id: {$patient->patient_id}, voucher_id: {$voucher->voucher_id}");
        }

        $products = $order->data['items'] ?? [];
        if (empty($products)) {
            throw new \Exception("No products found in the order data for order_id: {$order->id}");
        }

        $dataForPharmacy = [
            'action' => 'order',
            'orderId' => $case->case_id,
            'shipTo' => 'patient',
            'billTo' => 'practice',
            'privacyConsent' => true,
            'patient' => [
                'id' => $patient->patient_id,
                'lastName' => $patientUser->last_name,
                'firstName' => $patientUser->first_name,
                'address' => $patientUser->address1,
                'address2' => $patientUser->address2,
                'city' => $patientUser->city,
                'region' => $patientUser->state,
                'postalCode' => $patientUser->zip,
                'countryCode' => $patientUser->country,
                'dob' => $patientUser->dob ? date('Ymd', strtotime($patientUser->dob)) : null,
                'gender' => [
                    0 => 'not known',
                    1 => 'male',
                    2 => 'female',
                    9 => 'not applicable',
                ][1], // Adjust dynamically if needed
                'phone' => $patientUser->phone,
                'patientIdType' => 'driverslicense',
                'patientId' => $patient->patient_id,
                'patientIdJurisdiction' => $patientUser->state,
            ],
            'customer' => [
                'abbreviation' => "",
                'name' => "$patientUser->first_name $patientUser->last_name",
                'address' => $patientUser->address1,
                'address2' => $patientUser->address2,
                'city' => $patientUser->city,
                'region' => $patientUser->state,
                'postalCode' => $patientUser->zip,
                'countryCode' => $patientUser->country,
                'phone' => $patientUser->phone,
            ],
            'hasPrescription' => $order['hasPrescription'] ?? false,
            'products' => array_map(function ($product) {
                return [
                    'sku' => strtolower(
                        preg_replace(
                            '/[^a-z0-9\-]/',
                            '',
                            str_replace(
                                ' ',
                                '-',
                                implode(' ', [
                                    $product['product_name'],
                                    $product['product_form'],
                                    $product['dose'],
                                ])
                            )
                        )
                    ),
                    'quantity' => $product['frequency_times'] * $product['no_of_months'],
                    'description' => sprintf(
                        "Introducing %s - designed to meet your healthcare needs effectively. Here's what you need to know:\n\n" .
                        "- Dosage: %s\n" .
                        "- Form: %s\n" .
                        "- Frequency: %s\n" .
                        "- Supply: A convenient %s-month supply, shipped %s\n" .
                        "- Doctor Visit: %s\n" .
                        "- Price: $%s per month\n" .
                        "- Amount for %s Months: $%s\n" .
                        "- Subtotal: $%s\n" .
                        "- Net Amount: $%s\n\n" .
                        "Stay on top of your healthcare routine with a reliable %s supply of %s, ensuring affordability and ease of use.",
                        $product['product_name'],
                        $product['dose'],
                        $product['product_form'],
                        $product['frequency'],
                        $product['no_of_months'],
                        $product['shipping_frequency'],
                        $product['doctor_visit_waived'] ? 'Enjoy waived doctor visit charges for your convenience.' : 'Doctor visit charges apply.',
                        $product['price'],
                        $product['no_of_months'],
                        $product['amount'],
                        $product['sub_total'],
                        $product['net_amount'],
                        $product['shipping_frequency'],
                        $product['product_name']
                    ),
                ];
            }, $products)
        ];

        // Create PharmacyHub order
        $pharmacyHubOrder = $pharmacyHub->createOrder($dataForPharmacy);
        //dd($pharmacyHubOrder);
        // Save PharmacyHub order in the case
        $case->pharmacy_hub_order = $pharmacyHubOrder;
        $case->save();

        $pharmacyHubOrderArray = is_array($pharmacyHubOrder) ? $pharmacyHubOrder : (array)$pharmacyHubOrder;

        Log::channel('pharmacyhub_log')->info('Pharmacy Hub Order created successfully:', $pharmacyHubOrderArray);
    
    } catch (\Exception $e) {
        // Log the error for debugging
        Log::channel('pharmacyhub_log')->error('Error creating Pharmacy Hub Order:', [
            'message' => $e->getMessage(),
            'case_id' => $case->case_id ?? null,
            'trace' => $e->getTraceAsString(),
        ]);

        // Optionally rethrow or handle the error based on business requirements
        throw $e;
    }
}

}
