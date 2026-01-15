<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\BlogService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Exports\BlogExport;
use Maatwebsite\Excel\Facades\Excel;

class BlogController extends Controller {
  use ApiResponse;

	private $blogService;

	public function __construct(BlogService $blogService) {
		$this->blogService = $blogService;
	}

	public function index() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Blogs'],
    ];

    $pageAttributes = [
      'title' => 'Blogs'
    ];

    if (request()->ajax()) {
      $blogs = $this->blogService->index();

      return $this->success($blogs, 'Blogs fetched successfully.');
    }

    return view('blogs.index', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes
		]);
	}

  public function create() {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Add Blog'],
    ];

    $pageAttributes = [
      'title' => 'Add Blog'
    ];

    return view('blogs.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes
		]);
	}

	public function store(Request $request) {
    try {
      $validator = Validator::make($request->all(), [
        'title' => ['required', 'string', 'min:4', 'max:255', 'unique:blogs,title'],
        'slug' => ['nullable', 'string', 'min:4', 'max:255', 'unique:blogs,slug'],
        'short_description' => ['nullable', 'string', 'max:500'],
        'content' => ['required', 'string'],
        'featured_image' => ['nullable', 'image', 'max:1024', 'mimes:png,jpg,jpeg'],
        'meta_title' => ['nullable', 'string', 'max:150'],
        'meta_description' => ['nullable', 'string', 'max:500'],
        'meta_keywords' => ['nullable', 'string', 'max:255'],
        'status' => ['nullable', 'boolean'],
        'is_featured' => ['nullable', 'boolean'],
        'published_at' => ['nullable', 'date']
      ]);
  
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $createBlog = $this->blogService->create($request->post());
  
      return redirect()->route('blogs.edit', $createBlog->id)->with('success', 'Blog created successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function edit($id) {
    $breadCrumbItems = [
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'Edit Blog'],
    ];

    $pageAttributes = [
      'title' => 'Edit Blog'
    ];

    $editBlog = $this->blogService->edit($id);

    return view('blogs.create-update', [
			'breadCrumbItems' => $breadCrumbItems,
			'pageAttributes' => $pageAttributes,
      'blog' => $editBlog
		]);
	}

	public function update(Request $request, $id) {
    try {
      $validator = Validator::make($request->all(), [
        'title' => ['required', 'string', 'min:4', 'max:255', Rule::unique('blogs', 'title')->ignore($id)],
        'slug' => ['nullable', 'string', 'min:4', 'max:255', Rule::unique('blogs', 'slug')->ignore($id)],
        'short_description' => ['nullable', 'string', 'max:500'],
        'content' => ['required', 'string'],
        'featured_image' => ['nullable', 'image', 'max:1024', 'mimes:png,jpg,jpeg'],
        'meta_title' => ['nullable', 'string', 'max:150'],
        'meta_description' => ['nullable', 'string', 'max:500'],
        'meta_keywords' => ['nullable', 'string', 'max:255'],
        'status' => ['nullable', 'boolean'],
        'is_featured' => ['nullable', 'boolean'],
        'published_at' => ['nullable', 'date']
      ]);

      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }
  
      $updateBlog = $this->blogService->update($id, $request->post());
  
      return redirect()->route('blogs.edit', $id)->with('success', 'Blog updated successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

	public function destroy($id) {
    try {
      $deleteBlog = $this->blogService->destroy($id);
    
      return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', $e->getMessage())->withInput();
    }
	}

  public function export() {
    return Excel::download(new BlogExport, 'blogs.csv');
  }
}

