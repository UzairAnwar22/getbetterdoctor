<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use App\Models\Treatment;
use App\Models\Medication;
use App\Models\Blog;

class WebController extends Controller
{
  public function index() {
    $treatments = Treatment::select('name', 'slug', 'image')
      ->where('status', 1)
      ->orderBy('id', 'desc')
      ->get();
      
    return view('web.pages.index', compact('treatments'));
  }

  public function aboutUS() {
    return view('web.pages.about-us');
  }

  public function faq() {
    return view('web.pages.faq');
  }

  public function contactUS() {
    return view('web.pages.contact-us');
  }

  public function telehealthConsent() {
    return view('web.pages.telehealth-consent');
  }

  public function disclamer() {
    return view('web.pages.disclamer');
  }

  public function termsAndConditions() {
    return view('web.pages.terms-and-conditions');
  }

  public function privacyPolicy() {
    return view('web.pages.privacy-policy');
  }

  public function ForMen() {
    return view('web.pages.categories.for-men');
  }

  public function ForWomen() {
    return view('web.pages.categories.for-women');
  }

  public function allTreatments() {
    $treatments = Treatment::select('slug', 'name', 'description', 'image')
      ->where('status', 1)
      ->get();

    return view('web.pages.treatments.all-treatments', compact('treatments'));
  }

  public function showMedicineByTreatmentAndMedicineSlug($slug) {
    $medication = Medication::where('status', true)
      ->where('slug', $slug)
      ->first();

    $viewPath = 'web.pages.treatments.medications.';

    if ($medication) {
      return view($viewPath . 'single-medication', compact('medication'));
    } else {
      return view($viewPath . 'not-found', compact('slug'));
    }
  }

  public function treatmentsBySlug($slug) {
    $treatment = Treatment::select('id', 'slug', 'name', 'title', 'image', 'description')
      ->where('slug', $slug)
      ->where('status', 1)
      ->first();

    $medications = Medication::where('treatment_id', $treatment->id)
    ->where('status', 1)
    ->orderBy('sort', 'asc')
    ->get();
    
    $viewPath = 'web.pages.treatments.medications.';
		
    return view($viewPath . 'index', compact('medications', 'treatment'));
  }

  public function allBlogs() {
    $blogs = Blog::select('slug', 'title', 'short_description', 'featured_image', 'published_at')
      ->where('status', 1)
      ->get();

    return view('web.pages.blogs.all-blogs', compact('blogs'));
  }

  public function blogBySlug($slug) {
    $blog = Blog::select('id', 'slug', 'title', 'short_description', 'content', 'featured_image', 'meta_title', 'meta_description', 'meta_keywords', 'published_at')
      ->where('slug', $slug)
      ->where('status', 1)
      ->first();

    if (!$blog) {
      abort(404, 'Blog not found');
    }

    // Get latest blogs excluding current blog
    $latestBlogs = Blog::select('slug', 'title', 'short_description', 'featured_image', 'published_at')
      ->where('status', 1)
      ->where('id', '!=', $blog->id)
      ->orderBy('published_at', 'desc')
      ->orderBy('id', 'desc')
      ->limit(5)
      ->get();

    return view('web.pages.blogs.blog-detail', compact('blog', 'latestBlogs'));
  }
}