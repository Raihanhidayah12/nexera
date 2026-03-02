<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSetting extends Model
{
    protected $fillable = [
        'show_navbar',
        'show_hero',
        'show_features',
        'show_services',
        'show_projects',
        'show_testimonials',
        'show_contact',
        'show_footer',
        'show_whatsapp',
    ];

    protected $casts = [
        'show_navbar' => 'boolean',
        'show_hero' => 'boolean',
        'show_features' => 'boolean',
        'show_services' => 'boolean',
        'show_projects' => 'boolean',
        'show_testimonials' => 'boolean',
        'show_contact' => 'boolean',
        'show_footer' => 'boolean',
        'show_whatsapp' => 'boolean',
    ];
}

