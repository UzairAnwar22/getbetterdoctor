<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Notifications\CaseFollowUpNotification;

class SendCasesFollowUpEmails extends Command {
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'cases:send-cases-follow-up-emails';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Send follow-up emails for orders received 5 days ago';

	/**
	 * Execute the console command.
	 */
	public function handle() {
		$targetDate = now()->subDays(5)->format('Y-m-d');

		$orders = Order::whereDate('updated_at', $targetDate)
			->where('order_status', 'delivered')
			->with('user')
			->get();

		foreach ($orders as $order) {
			$user = $order->user;
			
			$user->notify(new CaseFollowUpNotification($user));
			
			$this->info("Sent follow-up email to: {$user->email}");
		}

		$this->info("Completed sending follow-up emails for {$targetDate}");
	}
}