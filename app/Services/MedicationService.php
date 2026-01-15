<?php
namespace App\Services;
use App\Models\Medication;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Support\Str;

class MedicationService {
  private $imagePath = 'images/web/medicines';

	public function index() {
    $filters = [
      'limit' => request()->input('limit', 10),
      'search' => request()->input('search', false),
      'orderBy' => request()->input('orderby', 'id:desc'),
      'treatment' => request()->input('treatment', NULL),
      'status' => request()->input('status', NULL)
    ];

    $transformedOrderBy = explode(':', $filters['orderBy']);

    list($column, $direction) = $transformedOrderBy;

		$medications = Medication::with('treatment')
      ->select('id', 'treatment_id', 'md_ques_id', 'slug', 'name', 'image', 'short_desc', 'generic_name', 'generic_form', 'sort', 'status');

    if (isset($filters['treatment'])) {
      $medications = $medications->whereHas('treatment', function($query) use ($filters) {
        $query->where('id', $filters['treatment']);
      });
    }

    if (isset($filters['search'])) {
      $medications = $medications->where('name', 'like', '%' . $filters['search'] . '%');
    }

    if (isset($filters['status'])) $medications = $medications->where('status', $filters['status']);

    $medications = $medications->orderBy($column, $direction)
			->paginate($filters['limit']);

    $totalMedications = $medications->total();

		$json = [
      'filters' => view('medications.filter', compact('filters', 'totalMedications'))->render(),
      'links' => view('medications.pagination', ['medications' => $medications])->render(),
      'table' => view('medications.table', ['medications' => $medications, 'tab' => 'medications'])->render(),
      'results' => $medications,
      'totalMedications' => $totalMedications
    ];

    return $json;
	}

  public function medications() {
    $medications = Medication::select('id', 'slug', 'name')
      ->orderBy('id', 'desc')
			->get();

    return $medications;
	}

	public function create(array $data) {
		$treatment = $data['treatment'];
    $mdId = $data['md_id'];
    $name = $data['name'];
    $slug = $data['slug'] ? Str::lower(Str::replace(['&', ' ' , "'", "`"], ['and', '-', '', ''], $data['slug'])) : Str::lower(Str::replace(['&', ' '], ['and', '-'], $data['name']));
    $image = request()->file('image');
    $bannerImage = request()->file('banner_image');
    $shortDescription = $data['short_description'];
    $description = $data['description'];
    $genericName = $data['generic_name'];
    $genericForm = $data['generic_form'];
    $title = $data['title'];
    $shortInfo = $data['short_info'];
    $stats = $data['stats'];
    $fullDescription = $data['full_description'];
    $drugSafetyInfo = $data['drug_safety_info'];
		$sort = $data['sort'];
		$isActive = $data['is_active'] ?? false;

    $imagePath = uploadImage($image, $this->imagePath);
    $bannerImagePath = uploadImage($bannerImage, $this->imagePath);

    $transformedFAQS = array_map(function($title, $details) {
      return [
        'title' => $title,
        'details' => $details
      ];
    }, $data['faqs']['title'], $data['faqs']['details']);
    
    $medication = new Medication();
    $medication->treatment_id = $treatment;
    $medication->md_ques_id = $mdId;
		$medication->name = $name;
    $medication->slug = $slug;
    $medication->image = $imagePath;
    $medication->banner_image = $bannerImagePath;
    $medication->short_desc = $shortDescription;
    $medication->description = $description;
    $medication->generic_name = $genericName;
    $medication->generic_form = $genericForm;
    $medication->title = $title;
    $medication->short_description = $shortInfo;
    $medication->stats = $stats;
    $medication->full_description = $fullDescription;
    $medication->drug_safety_info = $drugSafetyInfo;
    $medication->faqs = json_encode($transformedFAQS);
    $medication->sort = $sort;
    $medication->status = $isActive;
		$medication->save();

    return $medication;
	}

	public function edit(int $id) {
		$medication = Medication::where('id', $id)
      ->first();

		if (!$medication) {
			throw new ModelNotFoundException('Medication not found.');
		}

    $transformedFaqs = json_decode($medication->faqs, true);

    return (object) [
      'id' => $medication->id,
      'treatment_id' => $medication->treatment_id,
      'md_ques_id' => $medication->md_ques_id,
      'slug' => $medication->slug,
      'name' => $medication->name,
      'short_desc' => $medication->short_desc,
      'description' => $medication->description,
      'generic_name' => $medication->generic_name,
      'generic_form' => $medication->generic_form,
      'generic_desc' => $medication->generic_desc,
      'image' => $medication->image,
      'banner_image' => $medication->banner_image,
      'is_most_popular' => $medication->is_most_popular,
      'sort' => $medication->sort,
      'status' => $medication->status,
      'category_id' => $medication->category_id,
      'title' => $medication->title,
      'short_description' => $medication->short_description,
      'full_description' => $medication->full_description,
      'drug_safety_info' => $medication->drug_safety_info,
      'stats' => $medication->stats,
      'faqs' => $transformedFaqs
    ];
	}

	public function update(int $id, array $data) {
    $treatment = $data['treatment'];
    $mdId = $data['md_id'];
		$name = $data['name'];
    $slug = $data['slug'] ? Str::lower(Str::replace(['&', ' ' , "'", "`"], ['and', '-', '', ''], $data['slug'])) : Str::lower(Str::replace(['&', ' '], ['and', '-'], $data['name']));
    $image = request()->file('image');
    $bannerImage = request()->file('banner_image');
    $shortDescription = $data['short_description'];
    $description = $data['description'];
    $genericName = $data['generic_name'];
    $genericForm = $data['generic_form'];
    $title = $data['title'];
    $shortInfo = $data['short_info'];
    $stats = $data['stats'];
    $fullDescription = $data['full_description'];
    $drugSafetyInfo = $data['drug_safety_info'];
    $sort = $data['sort'];
		$isActive = $data['is_active'] ?? false;

		$medication = Medication::where('id', $id)
      ->first();

    if (!$medication) {
			throw new ModelNotFoundException('Medication not found.');
		}

    $transformedFAQS = array_map(function($title, $details) {
      return [
        'title' => $title,
        'details' => $details
      ];
    }, $data['faqs']['title'], $data['faqs']['details']);

		$medication->treatment_id = $treatment;
		$medication->md_ques_id = $mdId;
		$medication->name = $name;
    $medication->slug = $slug;
    $medication->short_desc = $shortDescription;
    $medication->description = $description;
    $medication->generic_name = $genericName;
    $medication->generic_form = $genericForm;
    $medication->title = $title;
    $medication->short_description = $shortInfo;
    $medication->stats = $stats;
    $medication->full_description = $fullDescription;
    $medication->drug_safety_info = $drugSafetyInfo;
    $medication->faqs = json_encode($transformedFAQS);
    $medication->sort = $sort;
    $medication->status = $isActive;

    if ($image) $medication->image = uploadImage($image, $this->imagePath);
    
    if ($bannerImage) $medication->banner_image = uploadImage($bannerImage, $this->imagePath);

		$medication->save();

    return $medication;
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