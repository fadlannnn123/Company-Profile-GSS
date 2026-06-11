<?php

namespace App\Http\Controllers;


use App\Models\CustomerExperience;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Setting;
use App\Models\VisionMission;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');

        $galleries = Gallery::latest()->get();
        $vision = VisionMission::where('type', 'vision')->first();
        $missions = VisionMission::where('type', 'mission')->get();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $customerExperiences = CustomerExperience::latest()->get();

        return view('home', compact('settings', 'galleries', 'vision', 'missions', 'services', 'customerExperiences'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($request->only('name', 'email', 'subject', 'message'));

        return back()->with('success', __('Message sent successfully!'));
    }
}
