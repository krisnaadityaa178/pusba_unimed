<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Service;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\TestSchedule;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get latest news
        $latestNews = News::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        // Get active services
        $services = Service::active()
            ->ordered()
            ->take(6)
            ->get();

        // Get recent gallery items
        $galleries = Gallery::active()
            ->ordered()
            ->take(8)
            ->get();

        // Get featured testimonials
        $testimonials = Testimonial::featured()
            ->latest()
            ->take(6)
            ->get();

        // Get upcoming test schedules
        $upcomingSchedules = TestSchedule::upcoming()
            ->available()
            ->with('service')
            ->take(5)
            ->get();

        // Stats
        $stats = [
            'total_tests' => \App\Models\Registration::where('status', \App\Models\Registration::STATUS_COMPLETED)->count(),
            'active_services' => Service::active()->count(),
            'satisfied_clients' => Testimonial::where('rating', '>=', 4)->count(),
            'upcoming_schedules' => TestSchedule::upcoming()->available()->count(),
        ];

        return view('home', compact(
            'latestNews',
            'services',
            'galleries',
            'testimonials',
            'upcomingSchedules',
            'stats'
        ));
    }
}