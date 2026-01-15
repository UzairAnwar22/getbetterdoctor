<?php
namespace App\Models;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DOMDocument;

class Medication extends Model {
	use HasFactory, SoftDeletes;

	protected $fillable = [
		'name',
		'short_desc',
		'description',
		'generic_name',
		'generic_desc',
	];

	public function getImageAttribute() {
		$url = $this->attributes['image'];

		if(File::exists(public_path($url))) {
			return URL::asset($url);
		}

		return '';
	}

	public function getBannerImageAttribute() {
		$url = $this->attributes['banner_image'];

		if(File::exists(public_path($url))) {
			return URL::asset($url);
		}

		return '';
	}

	public function doses() {
		return $this->hasMany(Doses::class, 'medication_id', 'id');
	}

	public function dose() {
		return $this->hasOne(Doses::class, 'medication_id', 'id')
			->where(function($query) {
				$query->where('is_default', true)
					->orWhere('is_most_popular', true);
			})
			->orderBy('is_default', 'desc')
			->orderBy('is_most_popular', 'desc')
			->orderBy('created_at', 'asc');
	}

	public function treatment() {
		return $this->belongsTo(Treatment::class, 'treatment_id', 'id');
	}

	public function category() {
		return $this->hasnMany(Category::class, 'category_id', 'id');
	}
}