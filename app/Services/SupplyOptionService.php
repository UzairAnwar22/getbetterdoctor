<?php
namespace App\Services;
use App\Models\SupplyOptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class SupplyOptionService {
  public function index() {
    $filters = [
      'limit' => request()->input('limit', 10),
      'search' => request()->input('search', false),
      'orderBy' => request()->input('orderby', 'id:desc'),
      'medication' => request()->input('medication', NULL),
      'dose' => request()->input('dose', NULL),
      'usageFrequency' => request()->input('usage_frequency', NULL),
      'status' => request()->input('status', NULL)
    ];

    $transformedOrderBy = explode(':', $filters['orderBy']);

    list($column, $direction) = $transformedOrderBy;

		$supplyOptions = SupplyOptions::with('usageFrequency.dose.medication')
      ->select('id', 'usage_frequency_id', 'no_of_months', 'shipping_frequency', 'doctor_visit_waived', 'doctor_visit_charges', 'is_most_popular', 'is_default', 'status');

    if (isset($filters['search'])) {
      $supplyOptions = $supplyOptions->where('shipping_frequency', 'like', '%' . $filters['search'] . '%');
    }

    if (isset($filters['medication'])) {
      $supplyOptions = $supplyOptions->whereHas('usageFrequency.dose.medication', function($query) use ($filters) {
        $query->where('id', $filters['medication']);
      });
    }

    if (isset($filters['dose'])) {
      $supplyOptions = $supplyOptions->whereHas('usageFrequency.dose', function($query) use ($filters) {
        $query->where('id', $filters['dose']);
      });
    }

    if (isset($filters['usageFrequency'])) {
      $supplyOptions = $supplyOptions->whereHas('usageFrequency', function($query) use ($filters) {
        $query->where('id', $filters['usageFrequency']);
      });
    }

    if (isset($filters['status'])) {
      $supplyOptions = $supplyOptions->where('status', $filters['status']);
    }

    $supplyOptions = $supplyOptions->orderBy($column, $direction)
			->paginate($filters['limit']);

    $totalSupplyOptions = $supplyOptions->total();

		$json = [
      'filters' => view('supplyOptions.filter', compact('filters', 'totalSupplyOptions'))->render(),
      'links' => view('supplyOptions.pagination', ['supplyOptions' => $supplyOptions])->render(),
      'table' => view('supplyOptions.table', ['supplyOptions' => $supplyOptions, 'tab' => 'Supply Options'])->render(),
      'results' => $supplyOptions,
      'totalSupplyOptions' => $totalSupplyOptions
    ];

    return $json;
	}

	public function create(array $data) {
    return DB::transaction(function () use ($data) {
      foreach ($data['no_of_months'] as $index => $noOfMonths) {
        $supplyOption = new SupplyOptions();
        $supplyOption->usage_frequency_id = $data['usage_frequency'];
        $supplyOption->no_of_months = $noOfMonths;
        $supplyOption->shipping_frequency = $data['shipping_frequency'][$index];
        $supplyOption->mdi_id = $data['mdi_id'][$index];
        $supplyOption->doctor_visit_waived = isset($data['doctor_visit_waived'][$index]) ? $data['doctor_visit_waived'][$index] : ($data['doctor_visit_charges'][$index] === 0 ? true : false);
        $supplyOption->doctor_visit_charges = $data['doctor_visit_charges'][$index];
        $supplyOption->is_most_popular = $data['is_popular'][$index] ?? false;
        $supplyOption->is_default = $data['is_default'][$index] ?? false;
        $supplyOption->status = $data['is_active'][$index] ?? false;
        $supplyOption->save();
      }

      return $supplyOption;
    });
	}

	public function edit(int $id) {
		$supplyOption = SupplyOptions::where('id', $id)
      ->first();

		if (!$supplyOption) {
			throw new ModelNotFoundException('Supply Option not found.');
		}
    
		return $supplyOption;
	}

	public function update(int $id, array $data) {
		$usageFrequency = $data['usage_frequency'];
		$noOfMonths = $data['no_of_months'];
		$shippingFrequency = $data['shipping_frequency'];
		$mdiID = $data['mdi_id'];
		$doctorVisitWaived = $data['doctor_visit_waived'] ?? false;
		$doctorVisitCharges = $data['doctor_visit_charges'];
		$isPopular = $data['is_popular'] ?? false;
		$isDefault = $data['is_default'] ?? false;
		$isActive = $data['is_active'] ?? false;

		$supplyOption = SupplyOptions::where('id', $id)
      ->first();

    if (!$supplyOption) {
			throw new ModelNotFoundException('Supply Option not found.');
		}

		$supplyOption->usage_frequency_id = $usageFrequency;
    $supplyOption->no_of_months = $noOfMonths;
    $supplyOption->shipping_frequency = $shippingFrequency;
    $supplyOption->mdi_id = $mdiID;
    $supplyOption->doctor_visit_waived = $doctorVisitWaived;
    $supplyOption->doctor_visit_charges = $doctorVisitCharges;
    $supplyOption->is_most_popular = $isPopular;
    $supplyOption->is_default = $isDefault;
    $supplyOption->status = $isActive;
		$supplyOption->save();

    return $supplyOption;
	}

	public function destroy(int $id) {
		$supplyOption = SupplyOptions::where('id', $id)
      ->first();

		if (!$supplyOption) {
			throw new ModelNotFoundException('Supply Option not found.');
		}

		$supplyOption->delete();

    return $supplyOption;
	}
}