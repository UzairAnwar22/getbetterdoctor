<?php
namespace App\Services;
use App\Models\Doses;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class DoseService {
  public function index() {
    $filters = [
      'limit' => request()->input('limit', 10),
      'search' => request()->input('search', false),
      'orderBy' => request()->input('orderby', 'id:desc'),
      'medication' => request()->input('medication', NULL),
      'status' => request()->input('status', NULL)
    ];

    $transformedOrderBy = explode(':', $filters['orderBy']);
    
    list($column, $direction) = $transformedOrderBy;

		$doses = Doses::with('medication')
      ->select('id', 'medication_id', 'dose_title', 'price_per_dose', 'is_most_popular', 'is_default', 'status');

    if (isset($filters['search'])) {
      $doses = $doses->where('dose_title', 'like', '%' . $filters['search'] . '%');
    }

    if (isset($filters['medication'])) {
      $doses = $doses->whereHas('medication', function($query) use ($filters) {
        $query->where('id', $filters['medication']);
      });
    }

    if (isset($filters['status'])) {
      $doses = $doses->where('status', $filters['status']);
    }

    $doses = $doses->orderBy($column, $direction)
			->paginate($filters['limit']);

    $totalDoses = $doses->total();

		$json = [
      'filters' => view('doses.filter', compact('filters', 'totalDoses'))->render(),
      'links' => view('doses.pagination', ['doses' => $doses])->render(),
      'table' => view('doses.table', ['doses' => $doses, 'tab' => 'doses'])->render(),
      'results' => $doses,
      'totalDoses' => $totalDoses
    ];

    return $json;
	}

  public function doses($medicineId = null) {
    $medications = Doses::with('medication')
      ->select('id', 'medication_id', 'dose_title');

    if ($medicineId) $medications->where('medication_id', $medicineId);
      
    $medications = $medications->orderBy('id', 'desc')
			->get();

    return $medications;
	}

	public function create(array $data) {
    return DB::transaction(function () use ($data) {
      foreach ($data['title'] as $index => $title) {
        $dose = new Doses();
        $dose->medication_id = $data['medication'];
        $dose->dose_title = $title;
        $dose->price_per_dose = $data['price'][$index];
        $dose->is_most_popular = $data['is_popular'][$index] ?? false;
        $dose->is_default = $data['is_default'][$index] ?? false;
        $dose->status = $data['is_active'][$index] ?? false;
        $dose->save();
      }

      return $dose;
    });
	}

	public function edit(int $id) {
		$dose = Doses::where('id', $id)
      ->first();

		if (!$dose) {
			throw new ModelNotFoundException('Dose not found.');
		}

		return $dose;
	}

	public function update(int $id, array $data) {
		$medication = $data['medication'];
		$title = $data['title'];
		$price = $data['price'];
		$isPopular = $data['is_popular'] ?? false;
		$isDefault = $data['is_default'] ?? false;
		$isActive = $data['is_active'] ?? false;

		$dose = Doses::where('id', $id)
      ->first();

    if (!$medication) {
			throw new ModelNotFoundException('Dose not found.');
		}

		$dose->medication_id = $medication;
		$dose->dose_title = $title;
		$dose->price_per_dose = $price;
    $dose->is_most_popular = $isPopular;
    $dose->is_default = $isDefault;
    $dose->status = $isActive;

		$dose->save();

    return $dose;
	}

	public function destroy(int $id) {
		$dose = Doses::where('id', $id)
      ->first();

		if (!$dose) {
			throw new ModelNotFoundException('Dose not found.');
		}

		$dose->delete();

    return $dose;
	}
}