<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\HomepageSection;
use App\Models\Project;
use App\Models\Service;
use App\Models\SeoSetting;
use Artesaos\SEOTools\Facades\SEOTools;

class HomeController extends Controller
{
    public function index()
    {
        // SEO
        $seo = SeoSetting::forPage('home');
        SEOTools::setTitle($seo?->meta_title ?? config('app.name') . ' | Engineering Power Solutions');
        SEOTools::setDescription($seo?->meta_description ?? 'NovaVolt delivers professional electrical engineering and power solutions.');
        if ($seo?->og_image) {
            SEOTools::opengraph()->addImage($seo->og_image);
        }

        // Data
        $sections     = HomepageSection::getAllActive();
        $services     = Service::active()->take(6)->get();
        $featured     = Project::featured()->with('category')->latest('completion_date')->take(6)->get();
        $certifications = Certification::latest()->take(6)->get();

        return view('public.home', compact('sections', 'services', 'featured', 'certifications'));
    }
}
