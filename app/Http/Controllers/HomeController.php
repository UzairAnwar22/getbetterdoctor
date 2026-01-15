<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Models\Patient;
use App\Models\Order;
use App\Models\Medication;
use App\Models\Treatment;

class HomeController extends Controller {
	public function dashboard() {
		$breadCrumbItems = [
			['label' => 'Home'],
		];

		$mostRecentOrders = Order::with('user', 'orderDetails.medication')
			->when(!in_array(auth()->user()->role->key, ['admin']), function ($query) {
				$query->where('user_id', auth()->id());
			})
			->orderBy('id', 'desc')
			->limit(in_array(auth()->user()->role->key, ['admin']) ? 3 : 5)
			->get();

		if(in_array(auth()->user()->role->key, ['admin'])) {
			$totalPatients = Patient::count();

			$totalOrders = Order::count();

			$totalMedications = Medication::count();

			$totalRevenue = Order::sum('total_amount');

			$mostRecentPatients = User::orderBy('id', 'desc')
				->limit(3)
				->get();

			$mostRecentMedicines = Medication::with('doses')
				->orderBy('id', 'desc')
				->limit(3)
				->get();

			$ordersTrends = Order::selectRaw('FLOOR((DAY(created_at) - 1) / 5) + 1 as period, COUNT(*) as count')
				->whereMonth('created_at', now()->month)
				->whereYear('created_at', now()->year)
				->groupBy('period')
				->orderBy('period', 'asc')
				->get()
				->mapWithKeys(function ($order) {
						$startDay = (($order->period - 1) * 5) + 1;
						$endDay = min($startDay + 4, now()->daysInMonth);
						
						return [
							$order->period => [
								'date' => sprintf('%s %d-%d', now()->format('M'), $startDay, $endDay),
								'count' => $order->count
							]
						];
				});

			$totalDays = now()->daysInMonth;
			$allPeriods = collect();
			
			for ($startDay = 1, $period = 1; $startDay <= $totalDays; $startDay += 5, $period++) {
				$endDay = min($startDay + 4, $totalDays);

				$allPeriods->put($period, [
					'date' => sprintf('%s %d-%d', now()->format('M'), $startDay, $endDay),
					'count' => 0
				]);
			}
			
			$ordersTrends = $allPeriods->replace($ordersTrends)->values();

			$treatments = Treatment::withCount(['medicines as medicines_count'])
				->get()
				->map(function ($treatment) {
					return [
						'name' => $treatment->name,
						'medicines_count' => $treatment->medicines_count
					];
				});
		} else {
			$totalPatients = 0;

			$totalOrders = 0;

			$totalMedications = 0;

			$totalRevenue = 0;

			$mostRecentPatients = [];

			$mostRecentMedicines = [];

			$ordersTrends = [];

			$treatments = [];
		}

		return view('dashboard', compact('breadCrumbItems', 'totalPatients', 'totalOrders', 'totalMedications', 'totalRevenue', 'mostRecentOrders', 'mostRecentPatients', 'mostRecentMedicines', 'ordersTrends', 'treatments'));
	}

	public function changePassword() {
		return view('auth.change-password');
	}

	public function updatePassword(Request $request) {
		# Validation
		$request->validate([
			'old_password' => 'required',
			'new_password' => 'required|confirmed',
		]);

		#Match The Old Password
		if(!Hash::check($request->old_password, auth()->user()->password)){
			return back()->with("error", "Old Password Doesn't match!");
		}

		#Update the new Password
		User::whereId(auth()->user()->id)->update([
			'password' => Hash::make($request->new_password)
		]);

		return back()->with("status", "Password changed successfully!");
	}
}