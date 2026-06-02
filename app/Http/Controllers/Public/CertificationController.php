<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\SeoSetting;
use Artesaos\SEOTools\Facades\SEOTools;

class CertificationController extends Controller
{
    public function index()
    {
        $seo = SeoSetting::forPage('certifications');
        SEOTools::setTitle($seo?->meta_title ?? 'Certifications | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? 'View NovaVolt\'s industry certifications and accreditations.');

        $certifications = Certification::latest('issue_date')->get();

        return view('public.certifications', compact('certifications'));
    }
}
