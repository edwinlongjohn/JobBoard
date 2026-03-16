<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;

class JobController extends Controller
{
    public function index(Request $request)
    {
        
        $query = Job::with('employer', 'category')->where('is_active', true);

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $sort = $request->input('sort', 'newest');
        if ($sort === 'salary') {
            $query->orderBy('salary_range', 'desc');
        } else {
            $query->latest();
        }

        $jobs = $query->paginate(10)->withQueryString();
        $categories = Category::all();
        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs,
            'categories' => $categories,
            'filters' => $request->only(['location', 'job_type', 'category_id', 'search', 'sort']),
        ]);
    }

    public function show(Job $job)
    {        
        abort_if(!$job->is_active && $job->employer_id !== auth()->id() && optional(auth()->user())->role !== 'admin', 404);
        $job->load('employer', 'category');
        $user = Auth::user();
        $application = '';
        if(Auth::check() && $user->role === 'seeker') {
            $application = Application::where('job_id', $job->id)->where('user_id', $user->id)->first();
        }
       
        return Inertia::render('Jobs/Show', [
            'job' => $job,
            'applied'=> $application,
        ]);
    }

    public function create()
    {
        return Inertia::render('Employer/Jobs/Create', [
            'categories' => Category::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'salary_range' => 'nullable|string',
            'location' => 'required|string',
            'job_type' => 'required|string',
            'deadline' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        $validated['employer_id'] = auth()->id();
        
        Job::create($validated);

        return redirect()->route('employer.jobs.index')->with('success', 'Job created successfully.');
    }

    public function edit(Job $job)
    {
        if ($job->employer_id !== auth()->id()) abort(403);

        return Inertia::render('Employer/Jobs/Edit', [
            'job' => $job,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, Job $job)
    {
        if ($job->employer_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'salary_range' => 'nullable|string',
            'location' => 'required|string',
            'job_type' => 'required|string',
            'deadline' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        $job->update($validated);

        return redirect()->route('employer.jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(Job $job)
    {
        if ($job->employer_id !== auth()->id()) abort(403);
        $job->delete();
        return redirect()->back()->with('success', 'Job deleted successfully.');
    }

    public function duplicate(Job $job)
    {
        if ($job->employer_id !== auth()->id()) abort(403);

        $newJob = $job->replicate();
        $newJob->title = $newJob->title . ' (Copy)';
        $newJob->is_active = false;
        $newJob->save();

        return redirect()->route('employer.jobs.edit', $newJob)->with('success', 'Job duplicated. Please review and activate.');
    }
}
