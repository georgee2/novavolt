<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SeoSetting;
use Artesaos\SEOTools\Facades\SEOTools;

class ServiceController extends Controller
{
    public function index()
    {
        $seo = SeoSetting::forPage('services');
        SEOTools::setTitle($seo?->meta_title ?? 'Our Services | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? 'Explore NovaVolt\'s full range of electrical engineering services.');

        $services = Service::active()->get();

        return view('public.services.index', compact('services'));
    }

    public function show(Service $service)
    {
        if (! $service->is_active) {
            abort(404);
        }

        $seo = $service->seoSetting;
        SEOTools::setTitle($seo?->meta_title ?? $service->title . ' | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? $service->short_description);

        return view('public.services.show', compact('service'));
    }
}
