<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FaqController extends Controller
{
    public function publicIndex()
    {
        $faqs = Faq::where('is_active', true)->orderBy('order_index')->get();
        return Inertia::render('Faq', [
            'faqs' => $faqs->groupBy('category'),
        ]);
    }

    public function index()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $faqs = Faq::orderBy('category', 'asc')->orderBy('order_index', 'asc')->get();
        return Inertia::render('Admin/Faqs/Index', [
            'faqs' => $faqs,
        ]);
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'category' => 'required|string',
            'order_index' => 'integer',
            'is_active' => 'boolean',
        ]);
        Faq::create($validated);
        return redirect()->back()->with('success', 'FAQ added.');
    }

    public function update(Request $request, Faq $faq)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'category' => 'required|string',
            'order_index' => 'integer',
            'is_active' => 'boolean',
        ]);
        $faq->update($validated);
        return redirect()->back()->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $faq->delete();
        return redirect()->back()->with('success', 'FAQ deleted.');
    }
}
