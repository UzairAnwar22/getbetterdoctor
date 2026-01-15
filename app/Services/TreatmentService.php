<?php
namespace App\Services;
use App\Models\Treatment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Support\Str;

class TreatmentService {
  private $imagePath = 'images/web/treatments';

	public function index() {
    $filters = [
      'limit' => request()->input('limit', 10),
      'search' => request()->input('search', false),
      'orderBy' => request()->input('orderby', 'id:desc')
    ];

    $transformedOrderBy = explode(':', $filters['orderBy']);
    list($column, $direction) = $transformedOrderBy;

		$treatments = Treatment::select('id', 'slug', 'name', 'image', 'description', 'is_show_menu', 'status');

    if (isset($filters['search'])) {
      $treatments = $treatments->where('name', 'like', '%' . $filters['search'] . '%');
    }

    $treatments = $treatments->orderBy($column, $direction)
			->paginate($filters['limit']);

    $totalTreatments = $treatments->total();

		$json = [
      'filters' => view('treatments.filter', compact('filters', 'totalTreatments'))->render(),
      'links' => view('treatments.pagination', ['treatments' => $treatments])->render(),
      'table' => view('treatments.table', ['treatments' => $treatments, 'tab' => 'treatments'])->render(),
      'results' => $treatments,
      'totalTreatments' => $totalTreatments
    ];

    return $json;
	}

  public function treatments() {
    $treatments = Treatment::select('id', 'slug', 'name')
			->get();

    return $treatments;
	}

	public function create(array $data) {
		$name = $data['name'];
    $slug = $data['slug'] ? Str::lower(Str::replace(['&', ' ' , "'", "`"], ['and', '-', '', ''], $data['slug'])) : Str::lower(Str::replace(['&', ' '], ['and', '-'], $data['name']));
    $title = $data['title'];
    $image = request()->file('image');
    $description = html_entity_decode($data['description']);
		$isShowMenu = $data['is_show_menu'] ?? false;
		$isActive = $data['is_active'] ?? false;

    $imagePath = uploadImage($image, $this->imagePath);

    $treatment = new Treatment();
    $treatment->name = $name;
    $treatment->slug = $slug;
    $treatment->title = $title;
    $treatment->image = $imagePath;
    $treatment->description = $description;
    $treatment->is_show_menu = $isShowMenu;
    $treatment->status = $isActive;
		$treatment->save();

    return $treatment;
	}

	public function edit(int $id) {
		$treatment = Treatment::select('id', 'name', 'slug', 'image', 'title', 'description', 'is_show_menu', 'status')
      ->where('id', $id)
      ->first();

		if (!$treatment) {
			throw new ModelNotFoundException('Treatment not found.');
		}

		return $treatment;
	}

	public function update(int $id, array $data) {
		$name = $data['name'];
    $slug = $data['slug'] ? Str::lower(Str::replace(['&', ' ' , "'", "`"], ['and', '-', '', ''], $data['slug'])) : Str::lower(Str::replace(['&', ' '], ['and', '-'], $data['name']));
    $title = $data['title'];
    $image = request()->file('image');
    $description = html_entity_decode($data['description']);
    $isShowMenu = $data['is_show_menu'] ?? false;
		$isActive = $data['is_active'] ?? false;

		$treatment = Treatment::where('id', $id)
      ->first();
      
		if (!$treatment) {
			throw new ModelNotFoundException('Treatment not found.');
		}

		$treatment->name = $name;
    $treatment->slug = $slug;
    $treatment->title = $title;
    $treatment->description = $description;
    $treatment->is_show_menu = $isShowMenu;
    $treatment->status = $isActive;

    if ($image) $treatment->image = uploadImage($image, $this->imagePath);

		$treatment->save();

    return $treatment;
	}

	public function destroy(int $id) {
		$treatment = Treatment::where('id', $id)
      ->first();

		if (!$treatment) {
			throw new ModelNotFoundException('Treatment not found.');
		}

		$treatment->delete();

    return $treatment;
	}
}