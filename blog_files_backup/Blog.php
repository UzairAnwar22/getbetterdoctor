<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

class Blog extends Model {
	use HasFactory, SoftDeletes;

	protected $fillable = [
		'title',
		'slug',
		'short_description',
		'content',
		'featured_image',
		'meta_title',
		'meta_description',
		'meta_keywords',
		'status',
		'is_featured',
		'published_at'
	];

	protected $casts = [
		'status' => 'boolean',
		'is_featured' => 'boolean',
		'published_at' => 'datetime'
	];

	public function getFeaturedImageAttribute() {
		$url = $this->attributes['featured_image'] ?? '';

		if($url && File::exists(public_path($url))) {
			return URL::asset($url);
		}

		return '';
	}
}

