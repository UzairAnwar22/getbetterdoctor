<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TreatmentService;
use App\Services\MedicationService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Exports\MedicationExport;
use Maatwebsite\Excel\Facades\Excel;

class MedicationController extends Controller {
  use ApiResponse;

	private $treatmentService;

	private $medicationservice;

	public function __construct(TreatmentService $treatmentService, MedicationService $medicationservice) {
		$this->treatmentService = $treatmentService;

		$this->medicationService = $medicationservice;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Medications'],
    ];

    $pageAttributes = [
      'title' => 'Medications'
    ];

    if (request()->ajax()) {
      $medications = $this->medicationService->index();

      return $this->success($medications, 'Medications fetched successfully.');
    }

    $treatments = $this->treatmentService->treatments();

    return view('medications.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'treatments' => $treatments
		]);
	}

  public function create() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Add Medication'],
    ];

    $pageAttributes = [
      'title' => 'Add Medication'
    ];

    $treatments = $this->treatmentService->treatments();

    return view('medications.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'treatments' => $treatments
		]);
	}

	public function store(Request $request) {
    try {
      $validator = Validator::make($request->all(), [
        'treatment' => ['required', 'integer', 'exists:treatments,id'],
        'md_id' => ['required', 'uuid'],
        'name' => ['required', 'string', 'min:4', 'max:255', 'unique:medications,name'],
        'slug' => ['nullable', 'string', 'min:4', 'max:255', 'unique:medications,slug'],
        'image' => ['required', 'image', 'max:5120', 'mimes:png,jpg,jpeg'],
        'banner_image' => ['required', 'image', 'max:5120', 'mimes:png,jpg,jpeg'],
        'short_description' => ['required', 'string'],
        'description' => ['required', 'string'],
        'generic_name' => ['required', 'string'],
        'generic_form' => ['required', 'string'],
        'title' => ['required', 'string', 'min:5', 'max:150'],
        'short_description' => ['required', 'string'],
        'stats' => ['required', 'string'],
        'full_description' => ['required', 'string'],
        'drug_safety_info' => ['required', 'string'],
        'faqs.title.*' => ['required', 'string', 'max: 150'],
        'faqs.details' => ['required', 'array'],
        'faqs.details.*' => ['required', 'string'],
        'sort' => ['required', 'integer'],
        'is_active' => ['nullable', 'boolean']
      ]);
  
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $createMedication = $this->medicationService->create($request->post());
  
      return redirect()->route('medications.edit', $createMedication->id)->with('success', 'Medication created successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function edit($id) {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Edit Medication'],
    ];

    $pageAttributes = [
      'title' => 'Edit Medication'
    ];

    $editMedication = $this->medicationService->edit($id);

    $treatments = $this->treatmentService->treatments();

    return view('medications.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'treatments' => $treatments,
      'medication' => $editMedication
		]);
	}

	public function update(Request $request, $id) {
    try {
      $validator = Validator::make($request->all(), [
        'treatment' => ['required', 'integer', 'exists:treatments,id'],
        'md_id' => ['required', 'uuid'],
        'name' => ['required', 'string', 'min:4', 'max:255', Rule::unique('medications', 'name')->ignore($id)],
        'slug' => ['nullable', 'string', 'min:4', 'max:255', Rule::unique('medications', 'slug')->ignore($id)],
        'image' => ['nullable', 'image', 'max:5120', 'mimes:png,jpg,jpeg'],
        'banner_image' => ['nullable', 'image', 'max:5120', 'mimes:png,jpg,jpeg'],
        'short_description' => ['required', 'string'],
        'description' => ['required', 'string'],
        'generic_name' => ['required', 'string'],
        'generic_form' => ['required', 'string'],
        'title' => ['required', 'string', 'min:5', 'max:150'],
        'short_description' => ['required', 'string'],
        'stats' => ['required', 'string'],
        'full_description' => ['required', 'string'],
        'drug_safety_info' => ['required', 'string'],
        'faqs.title' => ['required', 'array'],
        'faqs.title.*' => ['required', 'string', 'max: 150'],
        'faqs.details' => ['required', 'array'],
        'faqs.details.*' => ['required', 'string'],
        'sort' => ['required', 'integer'],
        'is_active' => ['nullable', 'boolean']
      ]);
      
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateMedication = $this->medicationService->update($id, $request->post());
      
      return redirect()->route('medications.edit', $id)->with('success', 'Medication updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function destroy($id) {
    try {
      $deleteMedication = $this->medicationService->destroy($id);
    
      return redirect()->route('medications.index')->with('success', 'Medication deleted successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

  public function export() {
    return Excel::download(new MedicationExport, 'medications.csv');
  }
}