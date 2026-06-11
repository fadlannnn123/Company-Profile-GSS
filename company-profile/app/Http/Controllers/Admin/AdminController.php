<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\CustomerExperience;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Setting;
use App\Models\ContactMessage;
use App\Models\VisionMission;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {

        $totalGalleries = Gallery::count();
        $totalMessages = ContactMessage::count();
        $totalServices = Service::count();
        $totalCustomers = CustomerExperience::count();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalGalleries', 'totalMessages', 'totalServices', 'totalCustomers', 'recentMessages'));
    }

    public function messages()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function destroyMessage(ContactMessage $contactMessage)
    {
        $contactMessage->delete();
        return back()->with('success', 'Message deleted successfully.');
    }

    public function visionMission()
    {
        $vision = VisionMission::where('type', 'vision')->first();
        $missions = VisionMission::where('type', 'mission')->get();
        return view('admin.vision-mission.index', compact('vision', 'missions'));
    }

    public function updateVisionMission(Request $request)
    {
        // Update Vision
        $request->validate([
            'vision_id' => 'required|string',
            'vision_en' => 'required|string',
        ]);

        VisionMission::updateOrCreate(
            ['type' => 'vision'],
            ['content_id' => $request->vision_id, 'content_en' => $request->vision_en]
        );

        // Update Missions
        VisionMission::where('type', 'mission')->delete();
        if ($request->has('missions')) {
            foreach ($request->missions as $mission) {
                if (!empty($mission['content_id']) && !empty($mission['content_en'])) {
                    VisionMission::create([
                        'type' => 'mission',
                        'content_id' => $mission['content_id'],
                        'content_en' => $mission['content_en'],
                    ]);
                }
            }
        }

        return back()->with('success', 'Vision & Mission updated successfully.');
    }
}
