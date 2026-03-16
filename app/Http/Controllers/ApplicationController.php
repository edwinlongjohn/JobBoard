<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Check if already applied
        if (Application::where('user_id', auth()->id())->where('job_id', $job->id)->exists()) {
            return redirect()->back()->with('error', 'You have already applied for this job.');
        }

        $application = new Application();
        $application->user_id = auth()->id();
        $application->job_id = $job->id;
        $application->cover_letter = $request->cover_letter;

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $application->resume_path = $path;
        } elseif (auth()->user()->resume_path) {
            $application->resume_path = auth()->user()->resume_path;
        }

        $application->save();

        return redirect()->route('jobs.show', $job)->with('success', 'Successfully applied for the job!');
    }

    public function seekerIndex()
    {
        $applications = Application::with('job.employer')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return Inertia::render('Seeker/Applications/Index', [
            'applications' => $applications,
        ]);
    }

    public function seekerShow(Application $application)
    {
        if ($application->user_id !== auth()->id()) abort(403);
        
        $application->load('job.employer');

        return Inertia::render('Seeker/Applications/Show', [
            'application' => $application,
        ]);
    }

    public function seekerEdit(Application $application)
    {
        if ($application->user_id !== auth()->id()) abort(403);
        if ($application->status !== 'pending') abort(403);

        $application->load('job.employer');

        return Inertia::render('Seeker/Applications/Edit', [
            'application' => $application,
        ]);
    }

    public function seekerUpdate(Request $request, Application $application)
    {
        if ($application->user_id !== auth()->id()) abort(403);
        if ($application->status !== 'pending') abort(403);

        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $application->cover_letter = $request->cover_letter;

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $application->resume_path = $path;
        }

        $application->save();

        return redirect()->route('applications.show', $application)->with('success', 'Your application has been updated.');
    }

    public function employerIndex(Job $job)
    {
        if ($job->employer_id !== auth()->id()) abort(403);

        $applications = $job->applications()->with('user')->latest()->paginate(10);

        return Inertia::render('Employer/Applications/Index', [
            'job' => $job,
            'applications' => $applications,
        ]);
    }

    public function employerShow(Application $application)
    {
        $application->load('job', 'user');
        if ($application->job->employer_id !== auth()->id()) abort(403);

        return Inertia::render('Employer/Applications/Show', [
            'application' => $application,
        ]);
    }

    public function updateStatus(Request $request, Application $application)
    {
        $application->load('job');
        if ($application->job->employer_id !== auth()->id()) abort(403);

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
