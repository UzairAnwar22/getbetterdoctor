<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use DOMDocument;

class Treatment extends Model {
	use HasFactory;

	public function getImageAttribute() {
		$url = $this->attributes['image'];

		if(File::exists(public_path($url))) {
			return URL::asset($url);
		}

		return '';
	}

	public function medicines() {
		return $this->hasMany(Medication::class, 'treatment_id', 'id');
	}
}