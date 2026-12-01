<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Faq;
use App\Models\Setting;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('status', true)->get();

        $services = Service::where('status', true)->get();

        $blogs = Blog::where('status', true)
            ->latest()
            ->take(3)
            ->get();

        $galleries = Gallery::latest()
            ->take(8)
            ->get();

        $faqs = Faq::where('status', true)->get();

        $settings = Setting::first();

        $reviews = Review::with([
            'customer',
            'booking',
            'staff'
        ])
        ->where('status', true)
        ->latest()
        ->take(6)
        ->get();

        return view('frontend.home', compact(
            'banners',
            'services',
            'blogs',
            'galleries',
            'faqs',
            'settings',
            'reviews'
        ));
    }
}