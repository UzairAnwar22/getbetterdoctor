<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AppSettingsService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;

class AppSettingsController extends Controller {
  use ApiResponse;

	private $appSettingsService;

	public function __construct(AppSettingsService $appSettingsService) {
		$this->appSettingsService = $appSettingsService;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'App Settings'],
    ];

    $pageAttributes = [
      'title' => 'App Settings'
    ];

    $appSettings = $this->appSettingsService->index();

    return view('app-settings.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'appSettings' => $appSettings
		]);
	}

	public function update(Request $request) {
    try {
      $validator = Validator::make($request->all(), [
        'tiktok_url' => ['nullable', 'url'],
        'is_tiktok_url_enabled' => ['nullable', 'boolean'],
        'x_url' => ['nullable', 'url'],
        'is_x_url_enabled' => ['nullable', 'boolean'],
        'pinterest_url' => ['nullable', 'url'],
        'is_pinterest_url_enabled' => ['nullable', 'boolean'],
        'youtube_url' => ['nullable', 'url'],
        'is_youtube_url_enabled' => ['nullable', 'boolean'],
        'fb_url' => ['nullable', 'url'],
        'is_fb_url_enabled' => ['nullable', 'boolean'],
        'insta_url' => ['nullable', 'url'],
        'is_insta_url_enabled' => ['nullable', 'boolean']
      ]);
      
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateAppSettingsService = $this->appSettingsService->update($request->post());
  
      return redirect()->route('appSettings.index')->with('success', 'App Settings updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}
}