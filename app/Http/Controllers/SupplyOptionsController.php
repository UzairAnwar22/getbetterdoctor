<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SupplyOptionService;
use App\Services\MedicationService;
use App\Services\DoseService;
use App\Services\UsageFrequencyService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Exports\SupplyOptionsExport;
use Maatwebsite\Excel\Facades\Excel;

class SupplyOptionsController extends Controller {
  use ApiResponse;

	private $supplyOptionService;

	private $medicationService;
	
  private $doseService;

	private $usageFrequencyService;

	public function __construct(SupplyOptionService $supplyOptionService, MedicationService $medicationService, DoseService $doseService, UsageFrequencyService $usageFrequencyService) {
		$this->supplyOptionService = $supplyOptionService;

		$this->medicationService = $medicationService;
		
    $this->doseService = $doseService;

		$this->usageFrequencyService = $usageFrequencyService;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Supply Options'],
    ];

    $pageAttributes = [
      'title' => 'Supply Options'
    ];

    if (request()->ajax()) {
      $supplyOptions = $this->supplyOptionService->index();

      return $this->success($supplyOptions, 'Supply Options fetched successfully.');
    }

    $medications = $this->medicationService->medications();

    $doses = $this->doseService->doses();

    $usageFrequencies = $this->usageFrequencyService->usageFrequencies();

    return view('supplyOptions.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications,
      'doses' => $doses,
      'usageFrequencies' => $usageFrequencies
		]);
	}

  public function create() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Add Supply Option'],
    ];

    $pageAttributes = [
      'title' => 'Add Supply Option'
    ];

    $medications = $this->medicationService->medications();
    
    return view('supplyOptions.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications
		]);
	}

	public function store(Request $request) {
    try {
      $noOfMonths = [];

      for ($i = 1; $i <= 12; $i++) {
        $noOfMonths[] = $i;
      }

      $noOfMonths = implode(',', $noOfMonths);

      $validator = Validator::make($request->all(), [
        'medication' => ['required', 'integer', 'exists:medications,id'],
        'dose' => ['required', 'integer', 'exists:doses,id'],
        'usage_frequency' => ['required', 'integer', 'exists:usage_frequencies,id'],
        'no_of_months' => ['required', 'array'],
        'no_of_months.*' => ['required', 'in:' . $noOfMonths],
        'shipping_frequency' => ['required', 'array'],
        'shipping_frequency.*' => ['required', 'in:monthly,quarterly'],
        'mdi_id' => ['required', 'array'],
        'mdi_id.*' => ['required', 'uuid'],
        'doctor_visit_waived' => ['nullable', 'array'],
        'doctor_visit_waived.*' => ['nullable', 'boolean'],
        'doctor_visit_charges' => ['required', 'array'],
        'doctor_visit_charges.*' => ['required', 'regex:/^\d{1,6}(\.\d{1,2})?$/'],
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
  
      $createSupplyOption = $this->supplyOptionService->create($request->post());
  
      return redirect()->route('supplyOptions.edit', $createSupplyOption->id)->with('success', 'Supply Options created successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function edit($id) {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Edit Supply Option'],
    ];

    $pageAttributes = [
      'title' => 'Edit Supply Option'
    ];

    $editSupplyOption = $this->supplyOptionService->edit($id);

    $medications = $this->medicationService->medications();

    $doses = $this->doseService->doses($editSupplyOption->usageFrequency->dose->medication_id);

    $usageFrequencies = $this->usageFrequencyService->usageFrequencies($editSupplyOption->usageFrequency->dose_id);

    return view('supplyOptions.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications,
      'doses' => $doses,
      'usageFrequencies' => $usageFrequencies,
      'supplyOption' => $editSupplyOption
		]);
	}

	public function update(Request $request, $id) {
    try {
      $noOfMonths = [];

      for ($i = 1; $i <= 12; $i++) {
        $noOfMonths[] = $i;
      }

      $noOfMonths = implode(',', $noOfMonths);

      $validator = Validator::make($request->all(), [
        'medication' => ['required', 'integer', 'exists:medications,id'],
        'dose' => ['required', 'integer', 'exists:doses,id'],
        'usage_frequency' => ['required', 'integer', 'exists:usage_frequencies,id'],
        'no_of_months' => ['required', 'in:' . $noOfMonths],
        'shipping_frequency' => ['required', 'in:monthly,quarterly'],
        'mdi_id' => ['required', 'uuid'],
        'doctor_visit_waived' => ['nullable', 'boolean'],
        'doctor_visit_charges' => ['required', 'regex:/^\d{1,6}(\.\d{1,2})?$/'],
        'is_popular' => ['nullable', 'boolean'],
        'is_default' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'boolean']
      ]);
      
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateSupplyOption = $this->supplyOptionService->update($id, $request->post());
  
      return redirect()->route('supplyOptions.edit', $id)->with('success', 'Supply Option updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function destroy($id) {
    try {
      $deleteSupplyOption = $this->supplyOptionService->destroy($id);
    
      return redirect()->route('supplyOptions.index')->with('success', 'Supply Option deleted successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

  public function export() {
    return Excel::download(new SupplyOptionsExport, 'supply-options.csv');
  }
}