<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DoseService;
use App\Services\MedicationService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Exports\DosesExport;
use Maatwebsite\Excel\Facades\Excel;

class DoseController extends Controller {
  use ApiResponse;

	private $doseService;

	private $medicationservice;

	public function __construct(DoseService $doseService, MedicationService $medicationservice) {
		$this->doseService = $doseService;

		$this->medicationService = $medicationservice;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Doses'],
    ];

    $pageAttributes = [
      'title' => 'Doses'
    ];

    if (request()->ajax()) {
      $doses = $this->doseService->index();

      return $this->success($doses, 'Doses fetched successfully.');
    }

    $medications = $this->medicationService->medications();

    return view('doses.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications
		]);
	}

  public function create() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Add Dose'],
    ];

    $pageAttributes = [
      'title' => 'Add Dose'
    ];

    $medications = $this->medicationService->medications();

    return view('doses.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications
		]);
	}

	public function store(Request $request) {
    try {
      $validator = Validator::make($request->all(), [
        'medication' => ['required', 'integer', 'exists:medications,id'],
        'title' => ['required', 'array'],
        'title.*' => ['required', 'string', 'min:4', 'max:250'],
        'price' => ['required', 'array'],
        'price.*' => ['required', 'regex:/^\d{1,6}(\.\d{1,2})?$/'],
        'is_popular' => ['nullable', 'array'],
        'is_popular.*' => ['nullable', 'boolean'],
        'is_default' => ['nullable', 'array'],
        'is_default.*' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'array'],
        'is_active.*' => ['nullable', 'boolean']
      ]);
  
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $createDose = $this->doseService->create($request->post());
  
      return redirect()->route('doses.edit', $createDose->id)->with('success', 'Doses created successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function edit($id) {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Edit Dose'],
    ];

    $pageAttributes = [
      'title' => 'Edit Dose'
    ];

    $editDose = $this->doseService->edit($id);

    $medications = $this->medicationService->medications();

    return view('doses.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications,
      'dose' => $editDose
		]);
	}

	public function update(Request $request, $id) {
    try {
      $validator = Validator::make($request->all(), [
        'medication' => ['required', 'integer', 'exists:medications,id'],
        'title' => ['required', 'string', 'min:4', 'max:250'],
        'price' => ['required', 'regex:/^\d{1,6}(\.\d{1,2})?$/'],
        'is_popular' => ['nullable', 'boolean'],
        'is_default' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'boolean']
      ]);
      
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateDose = $this->doseService->update($id, $request->post());
  
      return redirect()->route('doses.edit', $id)->with('success', 'Dose updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function destroy($id) {
    try {
      $deleteDose = $this->doseService->destroy($id);
    
      return redirect()->route('doses.index')->with('success', 'Dose deleted successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

  public function getDropDownValues($medicineId) {
    if (request()->ajax()) {
      $doses = $this->doseService->doses($medicineId);
      
      $json = [
        'dropdown' => view('doses.dropdowns', compact('doses'))->render()
      ];

      return $this->success($json, 'Doses fetched successfully.');
    }
	}

  public function export() {
    return Excel::download(new DosesExport, 'doses.csv');
  }
}