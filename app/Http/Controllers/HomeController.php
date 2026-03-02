<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil setting pertama, kalau belum ada buat default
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

        return view('home', compact('settings'));
    }
}

