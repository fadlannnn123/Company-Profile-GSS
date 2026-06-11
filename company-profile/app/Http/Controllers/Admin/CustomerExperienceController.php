<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerExperience;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerExperienceController extends Controller
{
    public function index()
    {
        $customers = CustomerExperience::latest()->paginate(12);
        $settings = Setting::pluck('value', 'key');
        return view('admin.customer-experiences.index', compact('customers', 'settings'));
    }

    public function create()
    {
        return view('admin.customer-experiences.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $data = $request->only('company_name');
        $data['logo'] = $request->file('logo')->store('customer-experiences', 'public');

        CustomerExperience::create($data);

        return redirect()->route('admin.customer-experiences.index')->with('success', 'Customer experience added successfully.');
    }

    public function edit(CustomerExperience $customerExperience)
    {
        return view('admin.customer-experiences.edit', compact('customerExperience'));
    }

    public function update(Request $request, CustomerExperience $customerExperience)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $data = $request->only('company_name');

        if ($request->hasFile('logo')) {
            Storage::disk('public')->delete($customerExperience->logo);
            $data['logo'] = $request->file('logo')->store('customer-experiences', 'public');
        }

        $customerExperience->update($data);

        return redirect()->route('admin.customer-experiences.index')->with('success', 'Customer experience updated successfully.');
    }

    public function destroy(CustomerExperience $customerExperience)
    {
        Storage::disk('public')->delete($customerExperience->logo);
        $customerExperience->delete();

        return back()->with('success', 'Customer experience deleted successfully.');
    }

    public function updateSection(Request $request)
    {
        $keys = ['ce_label_id', 'ce_label_en', 'ce_subtitle_id', 'ce_subtitle_en'];

        foreach ($keys as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $request->input($key, '')]);
        }

        return back()->with('success', 'Section text updated successfully.');
    }
}
