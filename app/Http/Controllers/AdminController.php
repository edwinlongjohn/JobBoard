<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\Review;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'users' => User::count(),
                'jobs' => Job::count(),
                'applications' => Application::count(),
            ],
            'recentActivities' => Application::with('user', 'job')->latest()->take(5)->get(),
        ]);
    }

    public function users()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        return Inertia::render('Admin/Users', [
            'users' => User::latest()->paginate(20),
        ]);
    }

    public function updateUserRole(Request $request, User $user)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $request->validate(['role' => 'required|in:admin,employer,seeker']);
        $user->role = $request->role;
        $user->save();
        
        return redirect()->back()->with('success', 'User role updated.');
    }

    public function toggleApproval(User $user)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $user->is_approved = !$user->is_approved;
        $user->save();
        
        $status = $user->is_approved ? 'approved' : 'unapproved';
        return redirect()->back()->with('success', "User successfully {$status}.");
    }

    public function jobs()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        return Inertia::render('Admin/Jobs', [
            'jobs' => Job::with('employer', 'category')->latest()->paginate(20),
        ]);
    }

    public function toggleJobStatus(Job $job)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $job->is_active = !$job->is_active;
        $job->save();

        $statusMessage = $job->is_active ? 'approved and is now active.' : 'marked as pending.';
        return redirect()->back()->with('success', "Job successfully {$statusMessage}");
    }

    public function reviews()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        return Inertia::render('Admin/Reviews', [
            'reviews' => Review::with('company', 'reviewer')->latest()->paginate(20),
        ]);
    }

    public function contacts()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        return Inertia::render('Admin/Contacts', [
            'contacts' => ContactSubmission::latest()->paginate(20),
        ]);
    }

    public function applicationsIndex()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        return Inertia::render('Admin/Applications/Index', [
            'applications' => Application::with('user', 'job.employer')->latest()->paginate(20),
        ]);
    }

    public function applicationsShow(Application $application)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $application->load('job.employer', 'user');

        return Inertia::render('Admin/Applications/Show', [
            'application' => $application,
            'isOwner' => true, // Admins always have full management rights
        ]);
    }

    public function updateApplicationStatus(Request $request, Application $application)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'feedback' => 'nullable|string',
        ]);

        $application->status = $request->status;
        $application->feedback = $request->feedback;
        $application->save();

        return redirect()->back()->with('success', 'Application status updated.');
    }
}
