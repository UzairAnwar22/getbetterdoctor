<?php
namespace App\Services;
use App\Models\UsageFrequency;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class UsageFrequencyService {
  public function index() {
    $filters = [
      'limit' => request()->input('limit', 10),
      'search' => request()->input('search', false),
      'orderBy' => request()->input('orderby', 'id:desc'),
      'medication' => request()->input('medication', NULL),
      'dose' => request()->input('dose', NULL),
      'status' => request()->input('status', NULL)
    ];

    $transformedOrderBy = explode(':', $filters['orderBy']);

    list($column, $direction) = $transformedOrderBy;

		$usageFrequencies = UsageFrequency::with('dose.medication')
      ->select('id', 'dose_id', 'frequency_times', 'frequency', 'type', 'refill', 'quantity', 'is_most_popular', 'is_default', 'status');

    if (isset($filters['search'])) {
      $usageFrequencies = $usageFrequencies->where('compound_id', 'like', '%' . $filters['search'] . '%');
    }

    if (isset($filters['medication'])) {
      $usageFrequencies = $usageFrequencies->whereHas('dose.medication', function($query) use ($filters) {
        $query->where('id', $filters['medication']);
      });
    }

    if (isset($filters['dose'])) {
      $usageFrequencies = $usageFrequencies->whereHas('dose', function($query) use ($filters) {
        $query->where('id', $filters['dose']);
      });
    }

    if (isset($filters['status'])) {
      $usageFrequencies = $usageFrequencies->where('status', $filters['status']);
    }

    $usageFrequencies = $usageFrequencies->orderBy($column, $direction)
			->paginate($filters['limit']);

    $totalUsageFrequencies = $usageFrequencies->total();

		$json = [
      'filters' => view('usageFrequencies.filter', compact('filters', 'totalUsageFrequencies'))->render(),
      'links' => view('usageFrequencies.pagination', ['usageFrequencies' => $usageFrequencies])->render(),
      'table' => view('usageFrequencies.table', ['usageFrequencies' => $usageFrequencies, 'tab' => 'Usage Frequencies'])->render(),
      'results' => $usageFrequencies,
      'totalUsageFrequencies' => $totalUsageFrequencies
    ];

    return $json;
	}

  public function usageFrequencies($doseId = null) {
    $usageFrequencies = UsageFrequency::with('dose.medication')
      ->select('id', 'dose_id', 'frequency', 'frequency_times');
    
    if ($doseId) $usageFrequencies->where('dose_id', $doseId);

    $usageFrequencies = $usageFrequencies->orderBy('id', 'desc')
			->get();

    return $usageFrequencies;
	}

	public function create(array $data) {
    return DB::transaction(function () use ($data) {
      foreach ($data['frequency'] as $index => $frequency) {
        $usageFrequency = new UsageFrequency();
        $usageFrequency->dose_id = $data['dose'];
        $usageFrequency->frequency = $frequency;
        $usageFrequency->frequency_times = $data['frequency_times'][$index];
        $usageFrequency->type = $data['type'][$index];
        $usageFrequency->refill = $data['refill'][$index];
        $usageFrequency->quantity = $data['quantity'][$index];
        $usageFrequency->direction = $data['direction'][$index];
        $usageFrequency->is_most_popular = $data['is_popular'][$index] ?? false;
        $usageFrequency->is_default = $data['is_default'][$index] ?? false;
        $usageFrequency->status = $data['is_active'][$index] ?? false;
        $usageFrequency->save();
      }

      return $usageFrequency;
    });
	}

	public function edit(int $id) {
		$usageFrequency = UsageFrequency::with('dose')
      ->where('id', $id)
      ->first();

		if (!$usageFrequency) {
			throw new ModelNotFoundException('Usage Frequency not found.');
		}

		return $usageFrequency;
	}

	public function update(int $id, array $data) {
		$medication = $data['dose'];
		$frequency = $data['frequency'];
		$frequencyTimes = $data['frequency_times'];
		$type = $data['type'];
		$refill = $data['refill'];
		$quantity = $data['quantity'];
		$direction = $data['direction'];
		$isPopular = $data['is_popular'] ?? false;
		$isDefault = $data['is_default'] ?? false;
		$isActive = $data['is_active'] ?? false;

		$usageFrequency = UsageFrequency::where('id', $id)
      ->first();

    if (!$medication) {
			throw new ModelNotFoundException('Dose not found.');
		}

		$usageFrequency->dose_id = $medication;
    $usageFrequency->frequency = $frequency;
    $usageFrequency->frequency_times = $frequencyTimes;
    $usageFrequency->type = $type;
    $usageFrequency->refill = $refill;
    $usageFrequency->quantity = $quantity;
    $usageFrequency->direction = $direction;
    $usageFrequency->is_most_popular = $isPopular;
    $usageFrequency->is_default = $isDefault;
    $usageFrequency->status = $isActive;
		$usageFrequency->save();

    return $usageFrequency;
	}

	public function destroy(int $id) {
		$usageFrequency = UsageFrequency::where('id', $id)
      ->first();

		if (!$usageFrequency) {
			throw new ModelNotFoundException('Usage Frequency not found.');
		}

		$usageFrequency->delete();

    return $usageFrequency;
	}
}