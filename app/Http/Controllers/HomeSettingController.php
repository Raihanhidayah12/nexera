<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;
use Illuminate\Http\Request;

class HomeSettingController extends Controller
{
    public function edit()
    {
        $settings = HomeSetting::first();

        if (! $settings) {
            $settings = HomeSetting::create([
                'show_navbar' => true,
                'show_hero' => true,
                'show_features' => true,
                'show_services' => true,
                'show_projects' => true,
                'show_testimonials' => true,
                'show_contact' => true,
                'show_footer' => true,
                'show_whatsapp' => true,
            ]);
        }

        return view('admin.home-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = HomeSetting::first();

        if (! $settings) {
            $settings = new HomeSetting();
        }

        $settings->fill([
            'show_navbar' => $request->boolean('show_navbar'),
            'show_hero' => $request->boolean('show_hero'),
            'show_features' => $request->boolean('show_features'),
            'show_services' => $request->boolean('show_services'),
            'show_projects' => $request->boolean('show_projects'),
            'show_testimonials' => $request->boolean('show_testimonials'),
            'show_contact' => $request->boolean('show_contact'),
            'show_footer' => $request->boolean('show_footer'),
            'show_whatsapp' => $request->boolean('show_whatsapp'),
        ]);

        $settings->save();

        return redirect()
            ->route('admin.home.edit')
            ->with('status', 'Home components updated successfully.');
    }
}

