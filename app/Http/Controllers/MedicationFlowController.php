<?php
namespace App\Http\Controllers;
use App\Models\Medication;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Web\DosesResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Web\DosesCollection;
use App\Models\Doses;
use App\Models\UsageFrequency;
use Exception;

class MedicationFlowController extends Controller {
	use ApiResponse;

	public function getDoses(Request $request) {
		try {
			$validator = Validator::make($request->all(), [
				'medication_id' => 'required'
			], [
				'required' => 'The :attribute is required',
			]);

			if ($validator->fails()) {
				return $this->error($validator->errors(), $validator->errors()->first(), 422);
			}

			$medication = Medication::where('id', $request->medication_id)
				->where('status', 1)
				->whereHas('treatment', function ($query) {
					$query->where('status', 1);
				})
				->with('doses', function ($query) {
					$query->where('status', 1);
				})
				->first();

			if (!$medication || count($medication->doses) === 0) {
				return $this->error([], __('Medication doesnot associate with this id:id', ['id' => $request->medication_id]), 404);
			}

			$doses = $medication->doses->load('medication');
			
			return $this->success($doses, 'Doses fetch successfully');
		} catch (Exception $e) {
			return $this->exception($e);
		}
	}

	public function getUsageFrequencies(Request $request) {
		try {
			$validator = Validator::make($request->all(), [
				'dose_id' => 'required'
			], [
				'required' => 'The :attribute is required',
			]);

			if ($validator->fails()) {
				return $this->error($validator->errors(), $validator->errors()->first(), 422);
			}

			$dose = Doses::where('id', $request->dose_id)
				->where('status', 1)
				->whereHas('medication', function ($query) {
					$query->where('status', 1)
						->whereHas('treatment', function ($query) {
							$query->where('status', 1);
						});
				})
				->with('usageFrequencies', function ($query) {
					$query->where('status', 1);
				})
				->first();
			
			if (!$dose || count($dose->usageFrequencies) === 0) {
				return $this->error([], __('doses doesnot associate with this id:id', ['id' => $request->dose_id]), 404);
			}

			$usageFrequencies = $dose->usageFrequencies->load('dose.medication');
			
			return $this->success($usageFrequencies, 'Usage frequencies fetch successfully');
		} catch (Exception $e) {
			return $this->exception($e);
		}
	}

	public function getSupplyOptions(Request $request) {
		try {
			$validator = Validator::make($request->all(), [
				'usage_frequency_id' => 'required'
			], [
				'required' => 'The :attribute is required',
			]);

			if ($validator->fails()) {
				return $this->error($validator->errors(), $validator->errors()->first(), 422);
			}

			$UsageFrequency = UsageFrequency::where('id', $request->usage_frequency_id)
				->where('status', 1)
				->whereHas('dose', function ($query) {
					$query->where('status', 1)
						->whereHas('medication', function ($query) {
							$query->where('status', 1)
							->whereHas('treatment', function ($query) {
								$query->where('status', 1);
							});
						});
				})
				->with('suppluOptions', function ($query) {
					$query->where('status', 1);
				})
				->first();

			if (!$UsageFrequency || count($UsageFrequency->suppluOptions) === 0) {
				return $this->error([], __('Usage frequency doesnot associate with this id:id', ['id' => $request->dose_id]), 404);
			}

			$suppluOptions = $UsageFrequency->suppluOptions->load('usageFrequency.dose.medication');
			
			return $this->success($suppluOptions, 'Usage frequencies fetch successfully');
		} catch (Exception $e) {
			return $this->exception($e);
		}
	}
}