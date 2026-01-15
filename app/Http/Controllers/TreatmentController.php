<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TreatmentService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Exports\TreatmentExport;
use Maatwebsite\Excel\Facades\Excel;

class TreatmentController extends Controller {
  use ApiResponse;

	private $treatmentService;

	public function __construct(TreatmentService $treatmentService) {
		$this->treatmentService = $treatmentService;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Treatments'],
    ];

    $pageAttributes = [
      'title' => 'Treatments'
    ];

    if (request()->ajax()) {
      $treatments = $this->treatmentService->index();

      return $this->success($treatments, 'Treatments fetched successfully.');
    }

    return view('treatments.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes
		]);
	}

  public function create() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Add Treatment'],
    ];

    $pageAttributes = [
      'title' => 'Add Treatment'
    ];

    return view('treatments.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes
		]);
	}

	public function store(Request $request) {
    try {
      $validator = Validator::make($request->all(), [
        'name' => ['required', 'string', 'min:4', 'max:255', 'unique:categories,name'],
        'slug' => ['nullable', 'string', 'min:4', 'max:255', 'unique:categories,slug'],
        'title' => ['nullable', 'string', 'min:4', 'max:150'],
        'image' => ['required', 'image', 'max:1024', 'mimes:png,jpg,jpeg'],
        'description' => ['required', 'string'],
        'is_show_menu' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'boolean']
      ]);
  
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $createTreatment = $this->treatmentService->create($request->post());
  
      return redirect()->route('treatments.edit', $createTreatment->id)->with('success', 'Treatment created successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function edit($id) {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Edit Treatment'],
    ];

    $pageAttributes = [
      'title' => 'Edit Treatment'
    ];

    $editTreatment = $this->treatmentService->edit($id);

    return view('treatments.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'treatment' => $editTreatment
		]);
	}

	public function update(Request $request, $id) {
    try {
      $validator = Validator::make($request->all(), [
        'name' => ['required', 'string', 'min:4', 'max:255', Rule::unique('treatments', 'name')->ignore($id)],
        'slug' => ['nullable', 'string', 'min:4', 'max:255', Rule::unique('treatments', 'slug')->ignore($id)],
        'title' => ['nullable', 'string', 'min:4', 'max:150'],
        'image' => ['nullable', 'image', 'max:1024', 'mimes:png,jpg,jpeg'],
        'description' => ['required', 'string'],
        'is_show_menu' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'boolean']
      ]);

      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateTreatment = $this->treatmentService->update($id, $request->post());
  
      return redirect()->route('treatments.edit', $id)->with('success', 'Treatment updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function destroy($id) {
    try {
      $deleteTreatment = $this->treatmentService->destroy($id);
    
      return redirect()->route('treatments.index')->with('success', 'Treatment deleted successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

  public function export() {
    return Excel::download(new TreatmentExport, 'treatments.csv');
  }
}