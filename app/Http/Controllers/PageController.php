<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Home page
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * About page
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Projects / Gallery page
     */
    public function projects()
    {
        return view('pages.projects');
    }

    /**
     * Contact page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Dashboard — protected by auth middleware in routes/web.php
     */
    public function dashboard()
    {
        return view('dashboard.index');
    }
}
