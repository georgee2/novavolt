<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'       => Project::whereNull('deleted_at')->count(),
            'services'       => Service::whereNull('deleted_at')->count(),
            'certifications' => Certification::whereNull('deleted_at')->count(),
            'messages'       => ContactMessage::count(),
            'new_messages'   => ContactMessage::where('status', 'new')->count(),
        ];

        $recentActivity = Activity::with('causer')
            ->latest()
            ->take(15)
            ->get();

        $recentMessages = ContactMessage::where('status', 'new')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentActivity', 'recentMessages'));
    }
}
