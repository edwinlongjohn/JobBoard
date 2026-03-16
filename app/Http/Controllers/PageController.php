<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;

class PageController extends Controller
{
    public function home()
    {
        $featuredJobs = Job::with('employer', 'category')
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();
            
        return Inertia::render('Welcome', [
            'featuredJobs' => $featuredJobs,
            'categories' => Category::withCount('jobs')->get(),
            'stats' => [
                'jobs' => Job::where('is_active', true)->count(),
                'companies' =>User::where('role', 'employer')->count(),
                'users' =>User::where('role', 'seeker')->count(),
            ]
        ]);
    }

    public function about()
    {
        return Inertia::render('About');
    }

    public function dashboard()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'employer') {
            if (!$user->is_approved) {
                return redirect()->route('applications.seeker');
            }
            return redirect()->route('employer.jobs.index'); // assumes this route name for resource
        } else {
            return redirect()->route('applications.seeker'); // redirects seeker to their applications page
        }
    }
}
