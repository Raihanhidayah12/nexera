<?php

namespace App\Http\Controllers;

class WebsiteCmsController extends Controller
{
    public function hero()
    {
        return view('admin.cms.hero');
    }

    public function navbar()
    {
        return view('admin.cms.navbar');
    }

    public function features()
    {
        return view('admin.cms.features');
    }

    public function portfolio()
    {
        return view('admin.cms.portfolio');
    }



    public function testimonials()
    {
        return view('admin.cms.testimonials');
    }


    public function footer()
    {
        return view('admin.cms.footer');
    }

    public function contact()
    {
        return view('admin.cms.contact');
    }

    public function whatsapp()
    {
        return view('admin.cms.whatsapp');
    }
    public function services()
    {
        return view('admin.cms.services');
    }
}

