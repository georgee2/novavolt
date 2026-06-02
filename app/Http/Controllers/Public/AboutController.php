<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\SeoSetting;
use Artesaos\SEOTools\Facades\SEOTools;

class AboutController extends Controller
{
    public function index()
    {
        $seo = SeoSetting::forPage('about');
        SEOTools::setTitle($seo?->meta_title ?? 'About Us | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? 'Learn about NovaVolt\'s mission, vision, and engineering expertise.');

        // Re-use stats section from homepage
        $stats = HomepageSection::getSection('stats');

        return view('public.about', compact('stats'));
    }
}
