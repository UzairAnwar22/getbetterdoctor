<?php

namespace App\Console\Commands;

use App\Models\Voucher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Notifications\CaseCreateNotification;
use App\Services\MDI\Partners\Cases as MDICasesService;
use App\Services\MDI\Partners\Voucher as MDIVoucherService;
use App\Models\Cases;
use Exception;

class CaseCreateAgainstVoucher extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cases:case-create-against-voucher';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Creates cases against vouchers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->logToFile('command_log.txt', 'Starting the case creation process against vouchers...');

        try {
            $vouchers = Voucher::whereDoesntHave('case')->get();

            foreach ($vouchers as $voucher) {
                $this->processVoucher($voucher);
            }

            $this->logToFile('command_log.txt', 'Cases creation process completed successfully.');
            $this->info('Cases creation process completed.');
        } catch (Exception $e) {
            $this->logFileError('Error during the case creation process', $e->getMessage());
            $this->error('Error during the case creation process: ' . $e->getMessage());
        }
    }

    /**
     * Process a single voucher to create a case.
     *
     * @param Voucher $voucher
     * @return void
     */
    private function processVoucher(Voucher $voucher): void
    {
        $mdiVoucherService = new MDIVoucherService();
        $mdiVoucherResponse = $mdiVoucherService->get($voucher->voucher_id);
        if ($this->isSuccess($mdiVoucherResponse)) {
            $mdiVoucher = $mdiVoucherResponse['data'];
            if($mdiVoucher['case_id']){
                $mdiCasesService = new MDICasesService();
                $mdiCasesResponse = $mdiCasesService->get($mdiVoucher['case_id']);

                if ($this->isSuccess($mdiCasesResponse)) {
                    $this->createCase($mdiCasesResponse['data'], $mdiVoucher);
                }
            }
        }
    }

    /**
     * Check if the API response was successful.
     *
     * @param array $response
     * @return bool
     */
    private function isSuccess(array $response): bool
    {
        return isset($response['success']) && $response['success'];
    }

    /**
     * Create a case from the MDI data.
     *
     * @param array $mdiCases
     * @param array $mdiVoucher
     * @return void
     */
    private function createCase(array $mdiCases, array $mdiVoucher): void
    {
        $case = new Cases();
        $case->case_no = 'CA-' . time();
        $case->case_id = $mdiVoucher['case_id'];
        $case->patient_id = $mdiCases['patient']['patient_id'];
        $case->voucher_id = $mdiVoucher['id'];
        $case->save();

        $user = optional($case->patient)->user;

        if ($user) {
            $case->load('voucher', 'patient.user');
            $user->notify(new CaseCreateNotification($user, $case));
            $this->logEmailNotification($user->email, [
                'case_no' => $case->case_no,
                'case_id' => $case->id
            ]);
        } else {
            $this->logFileError('User not found against this patient', $case->patient);
        }
    }

    /**
     * Log data to a file.
     *
     * @param string $fileName
     * @param string $message
     * @param array $data
     * @return void
     */
    private function logToFile(string $fileName, string $message, array $data = []): void
    {
        $filePath = storage_path('logs/mdi/' . $fileName);

        if (!File::exists($filePath)) {
            File::makeDirectory(dirname($filePath), 0755, true, true);
            File::put($filePath, '');
        }

        $logData = "\n" . $message . ' at ' . now()->format('M d, Y H:i:s') . "\n" . print_r($data, true);
        File::append($filePath, $logData);
    }

    /**
     * Log an error to a file.
     *
     * @param string $message
     * @param mixed $data
     * @return void
     */
    private function logFileError(string $message, $data): void
    {
        $this->logToFile('webhook_error_log.txt', $message, ['error_data' => $data]);
    }

    /**
     * Log email notification details to a file.
     *
     * @param string $email
     * @param array $data
     * @return void
     */
    private function logEmailNotification(string $email, array $data): void
    {
        $this->logToFile('email_notification_log.txt', 'Email notification sent to ' . $email, $data);
    }
}
