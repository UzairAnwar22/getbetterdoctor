<?php
namespace App\Services;
use App\Models\Blog;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Support\Str;

class BlogService {
  private $imagePath = 'images/web/blogs';

	public function index() {
    $filters = [
      'limit' => request()->input('limit', 10),
      'search' => request()->input('search', false),
      'orderBy' => request()->input('orderby', 'id:asc')
    ];

    $transformedOrderBy = explode(':', $filters['orderBy']);
    list($column, $direction) = $transformedOrderBy;

		$blogs = Blog::select('id', 'slug', 'title', 'short_description', 'featured_image', 'status', 'is_featured', 'published_at');

    if (!empty($filters['search'])) {
      $blogs = $blogs->where(function($query) use ($filters) {
        $query->where('title', 'like', '%' . $filters['search'] . '%')
          ->orWhere('short_description', 'like', '%' . $filters['search'] . '%');
      });
    }

    $blogs = $blogs->orderBy($column, $direction)
			->paginate($filters['limit']);

    $totalBlogs = $blogs->total();

		$json = [
      'filters' => view('blogs.filter', compact('filters', 'totalBlogs'))->render(),
      'links' => view('blogs.pagination', ['blogs' => $blogs])->render(),
      'table' => view('blogs.table', ['blogs' => $blogs, 'tab' => 'blogs'])->render(),
      'results' => $blogs,
      'totalBlogs' => $totalBlogs
    ];

    return $json;
	}

	public function create(array $data) {
		$title = $data['title'];
    $slug = $data['slug'] ? Str::lower(Str::replace(['&', ' ' , "'", "`"], ['and', '-', '', ''], $data['slug'])) : Str::lower(Str::replace(['&', ' '], ['and', '-'], $data['title']));
    $shortDescription = $data['short_description'] ?? null;
    $content = html_entity_decode($data['content']);
    $featuredImage = request()->file('featured_image');
    $metaTitle = $data['meta_title'] ?? null;
    $metaDescription = $data['meta_description'] ?? null;
    $metaKeywords = $data['meta_keywords'] ?? null;
		$status = isset($data['status']) && $data['status'] == '1' ? true : false;
		$isFeatured = isset($data['is_featured']) && $data['is_featured'] == '1' ? true : false;
    $publishedAt = $data['published_at'] ?? null;

    $imagePath = null;
    if ($featuredImage) {
      $imagePath = uploadImage($featuredImage, $this->imagePath);
    }

    $blog = new Blog();
    $blog->title = $title;
    $blog->slug = $slug;
    $blog->short_description = $shortDescription;
    $blog->content = $content;
    $blog->featured_image = $imagePath;
    $blog->meta_title = $metaTitle;
    $blog->meta_description = $metaDescription;
    $blog->meta_keywords = $metaKeywords;
    $blog->status = $status;
    $blog->is_featured = $isFeatured;
    $blog->published_at = $publishedAt;
		$blog->save();

    return $blog;
	}

	public function edit(int $id) {
		$blog = Blog::select('id', 'title', 'slug', 'short_description', 'content', 'featured_image', 'meta_title', 'meta_description', 'meta_keywords', 'status', 'is_featured', 'published_at')
      ->where('id', $id)
      ->first();

		if (!$blog) {
			throw new ModelNotFoundException('Blog not found.');
		}

		return $blog;
	}

	public function update(int $id, array $data) {
		$title = $data['title'];
    $slug = $data['slug'] ? Str::lower(Str::replace(['&', ' ' , "'", "`"], ['and', '-', '', ''], $data['slug'])) : Str::lower(Str::replace(['&', ' '], ['and', '-'], $data['title']));
    $shortDescription = $data['short_description'] ?? null;
    $content = html_entity_decode($data['content']);
    $featuredImage = request()->file('featured_image');
    $metaTitle = $data['meta_title'] ?? null;
    $metaDescription = $data['meta_description'] ?? null;
    $metaKeywords = $data['meta_keywords'] ?? null;
    $status = isset($data['status']) && $data['status'] == '1' ? true : false;
		$isFeatured = isset($data['is_featured']) && $data['is_featured'] == '1' ? true : false;
    $publishedAt = $data['published_at'] ?? null;

		$blog = Blog::where('id', $id)
      ->first();
      
		if (!$blog) {
			throw new ModelNotFoundException('Blog not found.');
		}

		$blog->title = $title;
    $blog->slug = $slug;
    $blog->short_description = $shortDescription;
    $blog->content = $content;
    $blog->meta_title = $metaTitle;
    $blog->meta_description = $metaDescription;
    $blog->meta_keywords = $metaKeywords;
    $blog->status = $status;
    $blog->is_featured = $isFeatured;
    $blog->published_at = $publishedAt;

    if ($featuredImage) {
      $blog->featured_image = uploadImage($featuredImage, $this->imagePath);
    }

		$blog->save();

    return $blog;
	}

	public function destroy(int $id) {
		$blog = Blog::where('id', $id)
      ->first();

		if (!$blog) {
			throw new ModelNotFoundException('Blog not found.');
		}

		$blog->delete();

    return $blog;
	}
}

