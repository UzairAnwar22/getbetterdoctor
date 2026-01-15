<?php
namespace App\Http\Controllers\Webhooks\MDI;
use Carbon\Carbon;
use App\Models\Cases;
use App\Models\Order;
use App\Models\Patient;
use App\Models\Voucher;
use App\Models\Webhook;
use Stripe\StripeClient;
use Illuminate\Http\Request;
use App\Services\PaymentLync;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use function PHPUnit\Framework\isJson;
use Stripe\Exception\ApiErrorException;
use App\Services\PharmacyHub\PharmacyHub;
use App\Notifications\CaseCreateNotification;
use App\Services\MDI\Partners\Cases as MDICases;
use App\Services\MDI\Partners\Voucher as MDIVoucher;
use App\Services\MDI\Partners\Voucher as PartnersVoucher;
use App\Notifications\CaseApprovedAndPaymentCaptureNotification;
use App\Services\MDI\Partners\Messages;
use App\Models\Chat;
use App\Models\ChatMessages;
use Illuminate\Support\Facades\DB;
use App\Events\MessageReceived;
use App\Notifications\WelcomeNotification;
use App\Notifications\DoctorAssignedNotification;
use App\Notifications\CaseApprovedNotification;
use App\Notifications\OrderPaymentSucceedNotification;
use App\Notifications\OrderPaymentFailedNotification;
use App\Notifications\CaseCancelledNotification;
use App\Notifications\CaseInProcessNotification;
use App\Notifications\CaseCompletedNotification;
use App\Notifications\CaseFollowUpNotification;
use App\Notifications\DoctorQuestionNotification;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {

            $requestData = $request->input();

            // Get the event type and data from the request
            $eventType = $requestData['event_type'];
            $eventData = $requestData;

            // Validate the incoming request
            if ($this->isInvalidRequest($eventType, $eventData)) {
                $this->logFileError('Invalid request payload', $eventType, $eventData);
                return false;
            }

            // Log the received webhook data
            $this->logWebhookData($requestData);

            // Handle the event based on its type
           $this->handleEvent($eventType, $eventData);

           return response()->json(['success' => true]);

        } catch (\Exception $e) {
            $this->logFileError('Internal Server Error: ' . $e->getMessage(), 'exception', $e);
        }
    }

    private function isInvalidRequest($eventType, $eventData): bool
    {
        return is_null($eventType) || is_null($eventData);
    }

    private function logWebhookData(array $data): void
    {
        $this->logToDatabase('mdi', 'Webhook received', $data['event_type'], $data);
        $this->logToFile('webhook_log.txt', 'Webhook log to database successgully:', $data);
    }

    private function logToDatabase(string $provider, string $message, string $eventType, $eventData): void
    {
        Webhook::create([
            'provider' => $provider, // Store prefix in the database
            'name' => $eventType,
            'metadata' => [
                'message' => $message,
                'data' => $eventData,
                'timestamp' => now(),
            ],
        ]);
    }

    private function handleEvent($eventType, $eventData)
    {

        // eventtypes
        // message_created
        // case_transferred_to_support
        // patient_created
        // patient_insurance_coverage_updated
        // voucher_created
        // patient_modified
        // voucher_used
        // case_created
        // case_assigned_to_clinician
        // case_cancelled
        // voucher_expired
        // voucher_reminder_sent
        // clinical_note_created
        // case_approved
        // case_processing
        // prescription_submitted
        // case_completed

        $this->saveDataToFile($eventType, $eventData);

        $eventHandlers = [
            'case_created' => 'handleCaseCreated',
            'prescription_submitted' => 'handleprescriptionSybmitted',
            'message_created' => 'handleMessageCreated',
            'case_assigned_to_clinician' => 'handleCaseAssignedToClinician',
            'case_cancelled' => 'handleCaseCancelled',
            'case_processing' => 'handleCaseProcessing',
            'case_completed' => 'handleCaseCompleted'
        ];

        if (isset($eventHandlers[$eventType])) {
            $handler = $eventHandlers[$eventType];

            return $this->$handler($eventData);
        }

        // Log unrecognized event type
        $this->logToFile('webhook_log.txt', 'Unrecognized event type', ['event_type' => $eventType]);
    }

    private function handleCaseCreated($eventData)
    {
        // get case info from mdi
        $MDICase = new MDICases();
        $MDICase = $MDICase->get($eventData['case_id']);
        if (isset($MDICase['success']) && $MDICase['success']) {
            $MDICase = $MDICase['data'];
            $mdiCasePatient = $MDICase['patient'];
            $case = Cases::where('case_id', $eventData['case_id'])->first();
            if(!$case){
                $case = new Cases();
                $case->case_no = 'CA-' . time();
                $case->case_id = $eventData['case_id'];
                $case->patient_id = $mdiCasePatient['patient_id'];
                $case->save();
            }

            // get vouchers againt this patient
            $patientId = $mdiCasePatient['patient_id'];

            $vouchers = Voucher::where('patient_id', $patientId)
                ->whereNull('case_id')
                ->get();

            foreach($vouchers as $voucher){
                // check voucher on mdi
                $MDIVoucher = new MDIVoucher();
                $MDIVoucher = $MDIVoucher->get($voucher->voucher_id);
                if(isset($MDIVoucher['success']) && $MDIVoucher['success']){
                    $MDIVoucherData = $MDIVoucher['data'];
                    if($MDIVoucherData['case_id'] !== $MDICase['case_id']){
                        continue;
                    }

                    // update case
                    $case->voucher_id = $voucher->voucher_id;
                    $case->save();

                    // update voucher
                    $voucher->case_id = $MDIVoucherData['case_id'];
                    $voucher->expires_at = $MDIVoucherData['expires_at'];
                    $voucher->save();
                }
            }

            $case->load('patient.user', 'voucher');

            // notify the user after case create
            $user = optional($case->patient)->user;
            if ($user) {

                if($user->notify(new CaseCreateNotification($user, $case))){
                    // Log email notification
                    $this->logEmailNotification([
                        'email' => $user->email,
                        'case_no' => $case->case_no,
                        'case_id' => $case->case_id,
                        'timestamp' => date('M d, Y H:i:s')
                    ], 'Email notification sent successfully.');
                } else {
                    $this->logEmailNotification([
                        'email' => $user->email,
                        'case_no' => $case->case_no,
                        'case_id' => $case->case_id,
                        'timestamp' => date('M d, Y H:i:s')
                    ], 'Failed to send email notification.');
                }

            } else {
                $this->logFileError('User not found against this patient', $eventData['event_type'], $eventData);
            }
        }
    }

    //send prescription approved and payment emails will be implement here
    private function handleprescriptionSybmitted($eventData)
    {
        $MDICases = new MDICases();
        $MDICases = $MDICases->get($eventData['case_id']);
        if (isset($MDICases['success']) && $MDICases['success']) {
            $MDICases = $MDICases['data'];
            $mdiCasePatient = $MDICases['patient'];
            $case = Cases::with(['patient.user', 'voucher'])->where('case_id', $eventData['case_id'])->first();

            $patient = $case->patient;

            $user = $patient->user;

            $user->notify(new CaseApprovedNotification($user));

            try{

                $this->capturePayment($case);

                $user->notify(new OrderPaymentSucceedNotification($user));
            } catch (Exception $e){
                $user->notify(new OrderPaymentFailedNotification($user));

                Log::error('Error occurred in capturePayment', [
                    'exception' => $e->getMessage(),
                    'case_id' => $case->id,  // Include case ID for context
                    'stack' => $e->getTraceAsString()
                ]);
            }

            try{
                $this->handleOrderCreateOnPharmacyHubAfterCaseCreate($case);
            } catch (\Exception $e){
                Log::error('Error occurred in handleOrderCreateOnPharmacyHubAfterCaseCreate', [
                    'exception' => $e->getMessage(),
                    'case_id' => $case->id,  // Include case ID for context
                    'stack' => $e->getTraceAsString()
                ]);
            }           

        }

    }

    private function saveDataToFile($eventType, $eventData)
    {
        $fileName = $eventType.'.txt';
        $filePath = storage_path('logs/mdi/' . $fileName);

        if (!File::exists($filePath)) {
            File::makeDirectory(dirname($filePath), 0755, true, true);
            File::put($filePath, '');
        }

        $logData = "\nCreate " . ucfirst(str_replace('_', ' ', $eventType)) . " at " . date('M d, Y H:i:s') . "\n" . print_r($eventData, true);

        return File::append($filePath, $logData);
    }

    private function logToFile(string $fileName, string $message, array $data = []): void
    {
        $filePath = storage_path('logs/mdi/' . $fileName);

        if (!File::exists($filePath)) {
            File::makeDirectory(dirname($filePath), 0755, true, true);
            File::put($filePath, '');
        }

        $logData = "\n" . $message . ' at ' . date('M d, Y H:i:s') . "\n" . print_r($data, true);
        File::append($filePath, $logData);
    }

    private function logFileError(string $message, string $eventType, $eventData): void
    {
        $errorData = ['event_type' => $eventType, 'event_data' => $eventData];
        $this->logToFile('webhook_error_log.txt', $message, $errorData);
    }

    private function logEmailNotification(array $logData, string $message)
    {
        $this->logToFile('email_notification_log.txt', $message, $logData);
    }

    private function handleOrderCreateOnPharmacyHubAfterCaseCreate($case)
    {
        try{
            // send order to pharmacy hub
            $pharmacyHub = new PharmacyHub();
            $patient = $case->patient;
            $voucher = $case->voucher;
            $patientUser = $patient->user;

            $order = Order::where('patient_id', $patient->patient_id)
            ->where('voucher_id', $voucher->voucher_id)
            ->where('user_id', $patient->user_id)
            ->first();

            $products = $order->data['items'];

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
                    'gender' => strtolower($patientUser->gender),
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
                'hasPrescription' => $order['hasPrescription'] ?? true,
                'products' => array_map(function($product){
                    return [
                        'sku' => strtolower(
                            preg_replace(
                                '/[^a-z0-9\-]/', // Allow only alphanumeric characters and hyphens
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
                },$products)
            ];

            $pharmacyHubOrder = $pharmacyHub->createOrder($dataForPharmacy);

            $case->pharmacy_hub_order = $pharmacyHubOrder;
            $case->save();

            Log::channel('pharmacyhub_req_log')->info('Pharmacy Hub Order request data:', $dataForPharmacy);
            Log::channel('pharmacyhub_log')->info("Pharmacy Hub", $pharmacyHubOrder);

            return true;

        } catch (\Exception $e){
            dd($e);
            Log::error('Error occurred in handleOrderCreateOnPharmacyHubAfterCaseCreate', [
                'exception' => $e->getMessage(),
                'case_id' => $case->id,  // Include case ID for context
                'stack' => $e->getTraceAsString()
            ]);
        }  
    }


    private function capturePayment($case){
        // get order
        $order = Order::whereHas('transaction')
            ->with('transaction')
            ->where('patient_id', $case->patient_id)
            ->where('voucher_id', $case->voucher_id)
            ->whereNull('case_id')
            ->first();

        // capture the amount after case apprived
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
                $transaction->paymentlync_trx_status = 'CC Captured';

                $oldStripeResponse = json_decode($transaction->response, true);
                $oldStripeResponse = $oldStripeResponse[0] ?? $oldStripeResponse;
                $newStripeResponse = [$oldStripeResponse, $paymentIntent];
                $transaction->response = json_encode($newStripeResponse);
                $transaction->auth_code = $charge['payment_intent'];
                $transaction->status = 1;
                $transaction->status_message = 'approved';
                $transaction->is_captured  = true;
                $transaction->save();

                $order->payment_status = $transaction->status;
                $newOrderPaymentResponse = [$order->payment_response, $transaction->response];
                $order->payment_response = $newOrderPaymentResponse;
                $order->case_id = $case->case_id;
                $order->order_status = 'Active';
                $order->save();

                Log::channel('payment_log')->info("Payment Intent Capture Success", [
                    'paymentIntentCapture' => $paymentIntentCapture,
                    'paymentIntent' => $paymentIntent
                ]);

                $user = $case->patient->user;

                // send payment capture notification
                if($user->notify(new CaseApprovedAndPaymentCaptureNotification($user, $case, $order))){
                    // Log email notification
                    $this->logEmailNotification([
                        'email' => $user->email,
                        'timestamp' => date('M d, Y H:i:s')
                    ], 'Payment email notification sent successfully.');
                } else {
                    $this->logEmailNotification([
                        'email' => $user->email,
                        'timestamp' => date('M d, Y H:i:s')
                    ], 'Failed to send payment email notification.');
                }

                return true;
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

                Log::channel('payment_log')->info("Payment Intent Capture Faild", [
                    'paymentIntentCapture' => $paymentIntentCapture,
                    'paymentIntent' => $paymentIntent
                ]);
            }
        }

        return false;
        
    }

    /**
     * Handles the creation of a new message in the chat.
     *
     * @param array $eventData The data associated with the event.
     * @return bool Returns true if the process was successful, false otherwise.
     */
    private function handleMessageCreated(array $eventData): bool {
        // Extract message and patient details from event data
        $messageId = $eventData['message_id'];
        $patientId = $eventData['patient_id'];

        // Begin database transaction
        DB::beginTransaction();

        try {
            // Fetch the message details from the MDI service
            $mdiService = new Messages();
            $messageData = $mdiService->getMessage([
                'patientId' => $patientId,
                'messageId' => $messageId
            ]);

            $messageDetails = $messageData['data'];
            $doctorDetails = $messageDetails['user'];
            
            // Extract relevant details about the doctor and the message
            $lastMessage = $messageDetails['text'];
            $doctorId = $doctorDetails['id'];
            $doctorFirstName = $doctorDetails['first_name'];
            $doctorLastName = $doctorDetails['last_name'];
            $doctorImage = $doctorDetails['photo'];

            // Retrieve patient record from the database
            $patient = Patient::with('user')
                ->where('patient_id', $patientId)
                ->first();

            $user = $patient->user;

            // Check if a chat already exists for the patient and doctor
            $chat = Chat::where('patient_id', $patientId)
                ->where('user_id', $patient->user_id)
                ->where('doctor_id', $doctorId)
                ->first();

            if (!isset($chat->id)) {
                // If no chat exists, create a new one
                $chat = new Chat();
                $chat->fill([
                    'message_id' => $messageId,
                    'user_id' => $patient->user_id,
                    'patient_id' => $patientId,
                    'doctor_id' => $doctorId,
                    'doctor_first_name' => $doctorFirstName,
                    'doctor_last_name' => $doctorLastName,
                    'doctor_photo' => $doctorImage,
                    'last_message' => $lastMessage
                ]);
                $chat->save();
            } else {
                // Update the existing chat with the latest message
                $chat->last_message = $lastMessage;
                $chat->save();
            }

            // Create a new chat message entry
            $chatMessage = new ChatMessages();
            $chatMessage->fill([
                'chat_id' => $chat->id,
                'message' => $lastMessage,
                'is_sent_by_patient' => false // false because the message is sent by the doctor
            ]);
            $chatMessage->save();

            // Commit the transaction if everything is successful
            DB::commit();

            $user->notify(new DoctorQuestionNotification($user));

            // Broadcast the message to the chat channel
            broadcast(new MessageReceived($chatMessage))->toOthers();

            // Return true indicating the operation was successful
            return true;
        } catch (\Exception $e) {
            // Rollback the transaction in case of an error
            DB::rollBack();

            // Log any errors that occurred during the process
            Log::error('Error occurred in handleMessageCreated', [
                'exception' => $e->getMessage(),
                'message_id' => $messageId,
                'stack' => $e->getTraceAsString()
            ]);

            // Return false indicating failure
            return false;
        }
    }

    private function handleCaseAssignedToClinician(array $eventData) {
        $caseId = $eventData['case_id'];

        $case = Cases::with('patient.user')
            ->where('case_id', $caseId)
            ->first();

        $patient = $case->patient;

        $user = $patient->user;

        $user->notify(new DoctorAssignedNotification($user));
    }
    
    private function handleCaseCancelled(array $eventData) {
        $caseId = $eventData['case_id'];

        $case = Cases::with('patient.user')
            ->where('case_id', $caseId)
            ->first();

        $patient = $case->patient;

        $user = $patient->user;

        $order = Order::where('patient_id', $patient->id)
        ->where('voucher_id', $case->voucher_id)
        ->update([
            'order_status' => 'cancelled'
        ]);

        $user->notify(new CaseCancelledNotification($user));
    }
    
    private function handleCaseProcessing(array $eventData) {
        $caseId = $eventData['case_id'];

        $case = Cases::with('patient.user')
            ->where('case_id', $caseId)
            ->first();

        $patient = $case->patient;

        $user = $patient->user;

        $user->notify(new CaseInProcessNotification($user));
    }
    
    private function handleCaseCompleted(array $eventData) {
        $caseId = $eventData['case_id'];

        $case = Cases::with('patient.user')
            ->where('case_id', $caseId)
            ->first();

        $patient = $case->patient;

        $user = $patient->user;

        $order = Order::where('patient_id', $patient->id)
        ->where('voucher_id', $case->voucher_id)
        ->first();

        $updateOrder = $order->update([
            'order_status' => 'Active'
        ]);

        $user->notify(new CaseCompletedNotification($user, $order));
        // $user->notify(new CaseFollowUpNotification($user));
    }
}