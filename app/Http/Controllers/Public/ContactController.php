<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\SeoSetting;
use App\Notifications\NewContactMessageNotification;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function index()
    {
        $seo = SeoSetting::forPage('contact');
        SEOTools::setTitle($seo?->meta_title ?? 'Contact Us | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? 'Get in touch with the NovaVolt engineering team.');

        $services = Service::active()->get();

        return view('public.contact', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'company'     => ['nullable', 'string', 'max:150'],
            'email'       => ['required', 'email', 'max:150'],
            'phone'       => ['nullable', 'string', 'max:30'],
            'service'     => ['nullable', 'string', 'max:150'],
            'message'     => ['required', 'string', 'min:20', 'max:2000'],
            // Honeypot — must remain empty
            'website'     => ['absent_if:website,null', 'max:0'],
        ]);

        // Honeypot check
        if ($request->filled('website')) {
            return redirect()->route('contact.index')->with('success', 'Thank you! We will be in touch soon.');
        }

        $message = ContactMessage::create([
            'name'       => $validated['name'],
            'company'    => $validated['company'] ?? null,
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'service'    => $validated['service'] ?? null,
            'message'    => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        // Send admin notification (queued)
        $adminEmail = config('mail.admin_notification_email', env('ADMIN_NOTIFICATION_EMAIL'));
        if ($adminEmail) {
            Notification::route('mail', $adminEmail)
                ->notify(new NewContactMessageNotification($message));
        }

        return redirect()->route('contact.index')->with('success', 'Thank you for reaching out! We will respond within 1–2 business days.');
    }
}
