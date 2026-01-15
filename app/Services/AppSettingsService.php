<?php
namespace App\Services;
use App\Models\AppSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class AppSettingsService {
  public function index() {
    $appSettings = AppSettings::first();
    
		return $appSettings;
	}

	public function update(array $data) {
		$tiktokURL = $data['tiktok_url'];
		$isTiktokURLEnabled	= $data['is_tiktok_url_enabled'] ?? false;
    $xURL = $data['x_url'];
		$isXURLEnabled = $data['is_x_url_enabled'] ?? false;
    $pinterestURL = $data['pinterest_url'];
		$isPinterestURLEnabled = $data['is_pinterest_url_enabled'] ?? false;
    $youtubeURL = $data['youtube_url'];
		$isYoutubeURLEnabled = $data['is_youtube_url_enabled'] ?? false;
    $fbURL = $data['fb_url'];
		$isFBURLEnabled	= $data['is_fb_url_enabled'] ?? false;
    $instaURL = $data['insta_url'];
		$isInstaURLEnabled = $data['is_insta_url_enabled'] ?? false;

		$appSettings = AppSettings::first();

    if (!$appSettings) {
			$appSettings = new AppSettings();
		}

		$appSettings->tiktok_url = $tiktokURL;
		$appSettings->is_tiktok_url_enabled = $isTiktokURLEnabled;
		$appSettings->x_url = $xURL;
		$appSettings->is_x_url_enabled = $isXURLEnabled;
		$appSettings->pinterest_url = $pinterestURL;
		$appSettings->is_pinterest_url_enabled = $isPinterestURLEnabled;
		$appSettings->youtube_url = $youtubeURL;
		$appSettings->is_youtube_url_enabled = $isYoutubeURLEnabled;
		$appSettings->fb_url = $fbURL;
		$appSettings->is_fb_url_enabled = $isFBURLEnabled;
		$appSettings->insta_url = $instaURL;
		$appSettings->is_insta_url_enabled = $isInstaURLEnabled;
		$appSettings->save();

    return $appSettings;
	}
}