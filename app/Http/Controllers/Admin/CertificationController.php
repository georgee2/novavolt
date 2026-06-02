<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    public function index()
    {
        $this->authorize('view certifications');
        $certifications = Certification::withTrashed()->latest('issue_date')->paginate(20);
        return view('admin.certifications.index', compact('certifications'));
    }

    public function create()
    {
        $this->authorize('create certifications');
        return view('admin.certifications.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create certifications');
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'issuer'      => 'nullable|string|max:200',
            'issue_date'  => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'certificate' => 'nullable|mimes:pdf,jpg,jpeg,png,webp|max:10240',
        ]);

        $cert = Certification::create($data);
        if ($request->hasFile('certificate')) {
            $cert->addMediaFromRequest('certificate')->toMediaCollection('certificate');
        }

        activity()->causedBy(auth()->user())->performedOn($cert)->log('created');
        return redirect()->route('admin.certifications.index')->with('success', 'Certification added.');
    }

    public function edit(Certification $certification)
    {
        $this->authorize('edit certifications');
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $this->authorize('edit certifications');
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'issuer'      => 'nullable|string|max:200',
            'issue_date'  => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'certificate' => 'nullable|mimes:pdf,jpg,jpeg,png,webp|max:10240',
        ]);

        $certification->update($data);
        if ($request->hasFile('certificate')) {
            $certification->clearMediaCollection('certificate');
            $certification->addMediaFromRequest('certificate')->toMediaCollection('certificate');
        }

        activity()->causedBy(auth()->user())->performedOn($certification)->log('updated');
        return redirect()->route('admin.certifications.index')->with('success', 'Certification updated.');
    }

    public function destroy(Certification $certification)
    {
        $this->authorize('delete certifications');
        $certification->delete();
        return redirect()->route('admin.certifications.index')->with('success', 'Certification deleted.');
    }
}
