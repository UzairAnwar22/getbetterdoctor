<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Blog;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class BlogExport implements FromCollection, WithHeadings
{
  /**
	* @return \Illuminate\Support\Collection
	*/
	public function collection(): Collection {
		$blogs = Blog::orderBy('id', 'desc')
			->get();

		return $blogs->map(function ($blog) {
			return [
				'id' => $blog->id,
				'title' => $blog->title,
				'slug' => $blog->slug,
				'short_description' => $blog->short_description,
				'content' => strip_tags($blog->content),
				'featured_image' => $blog->featured_image,
				'meta_title' => $blog->meta_title,
				'meta_description' => $blog->meta_description,
				'meta_keywords' => $blog->meta_keywords,
				'status' => $blog->status ? 'Yes' : 'No',
				'is_featured' => $blog->is_featured ? 'Yes' : 'No',
				'published_at' => $blog->published_at,
				'created_at' => $blog->created_at,
				'updated_at' => $blog->updated_at 
			];
		});
	}

	public function headings(): array {
		return [
			'ID', 
			'Title', 
			'Slug', 
			'Short Description',
			'Content',
			'Featured Image',
			'Meta Title',
			'Meta Description',
			'Meta Keywords',
			'Status',
			'Is Featured?',
			'Published At',
			'Created At',
			'Updated At'
		];
	}
}

