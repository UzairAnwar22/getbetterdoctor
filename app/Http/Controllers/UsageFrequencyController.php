<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UsageFrequencyService;
use App\Services\MedicationService;
use App\Services\DoseService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Exports\UsageFrequencyExport;
use Maatwebsite\Excel\Facades\Excel;

class UsageFrequencyController extends Controller {
  use ApiResponse;

	private $usageFrequencyService;

	private $medicationService;

	private $doseService;

	public function __construct(UsageFrequencyService $usageFrequencyService, MedicationService $medicationService, DoseService $doseService) {
		$this->usageFrequencyService = $usageFrequencyService;

		$this->medicationService = $medicationService;

		$this->doseService = $doseService;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Usage Frequencies'],
    ];

    $pageAttributes = [
      'title' => 'Usage Frequencies'
    ];

    if (request()->ajax()) {
      $usageFrequencies = $this->usageFrequencyService->index();

      return $this->success($usageFrequencies, 'Usage Frequencies fetched successfully.');
    }

    $medications = $this->medicationService->medications();

    $doses = $this->doseService->doses();

    return view('usageFrequencies.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications,
      'doses' => $doses
		]);
	}

  public function create() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Add Usage Frequency'],
    ];

    $pageAttributes = [
      'title' => 'Add Usage Frequency'
    ];

    $medications = $this->medicationService->medications();

    return view('usageFrequencies.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications
		]);
	}

	public function store(Request $request) {
    try {
      $validator = Validator::make($request->all(), [
        'medication' => ['required', 'integer', 'exists:medications,id'],
        'dose' => ['required', 'integer', 'exists:doses,id'],
        'frequency' => ['required', 'array'],
        'frequency.*' => ['required', 'string', 'in:month'],
        'frequency_times' => ['required', 'array'],
        'frequency_times.*' => ['required', 'integer'],
        'type' => ['required', 'array'],
        'type.*' => ['required', 'string', 'in:Medication,Compounds'],
        'refill' => ['required', 'array'],
        'refill.*' => ['required', 'integer'],
        'quantity' => ['required', 'array'],
        'quantity.*' => ['required', 'integer'],
        'direction' => ['required', 'array'],
        'direction.*' => ['required', 'string'],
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
  
      $createUsageFrequency = $this->usageFrequencyService->create($request->post());

      return redirect()->route('usageFrequencies.edit', $createUsageFrequency->id)->with('success', 'Usage Frequencies created successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function edit($id) {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Edit Usage Frequency'],
    ];

    $pageAttributes = [
      'title' => 'Edit Usage Frequency'
    ];

    $editUseageFrequency = $this->usageFrequencyService->edit($id);

    $medications = $this->medicationService->medications();

    $doses = $this->doseService->doses($editUseageFrequency->dose->medication_id);

    return view('usageFrequencies.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'medications' => $medications,
      'doses' => $doses,
      'useageFrequency' => $editUseageFrequency
		]);
	}

	public function update(Request $request, $id) {
    try {
      $validator = Validator::make($request->all(), [
        'medication' => ['required', 'integer', 'exists:medications,id'],
        'dose' => ['required', 'integer', 'exists:doses,id'],
        'frequency' => ['required', 'string', 'in:month'],
        'frequency_times' => ['required', 'integer'],
        'type' => ['required', 'string', 'in:Medication,Compounds'],
        'refill' => ['required', 'integer'],
        'quantity' => ['required', 'integer'],
        'direction' => ['required', 'string'],
        'is_popular' => ['nullable', 'boolean'],
        'is_default' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'boolean']
      ]);
      
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateUseageFrequency = $this->usageFrequencyService->update($id, $request->post());
  
      return redirect()->route('usageFrequencies.edit', $id)->with('success', 'Usage Frequency updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function destroy($id) {
    try {
      $deleteUseageFrequency = $this->usageFrequencyService->destroy($id);
    
      return redirect()->route('usageFrequencies.index')->with('success', 'Usage Frequency deleted successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

  public function getDropDownValues($doseId) {
    if (request()->ajax()) {
      $usageFrequencies = $this->usageFrequencyService->usageFrequencies($doseId);
      
      $json = [
        'dropdown' => view('usageFrequencies.dropdowns', compact('usageFrequencies'))->render()
      ];

      return $this->success($json, 'Usage Frequencies fetched successfully.');
    }
	}

  public function export() {
    return Excel::download(new UsageFrequencyExport, 'usage-frequencies.csv');
  }
}