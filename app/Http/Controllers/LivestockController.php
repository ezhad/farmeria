<?php

namespace App\Http\Controllers;

use App\Models\Livestock;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LivestockController extends Controller
{
    public function index()
    {
        return Inertia::render('Livestock/Index', [
            'livestock' => Livestock::with('user')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'species' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'purpose' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('livestock', 'public');
        }

        // $validated['user_id'] = auth()->id();

        Livestock::create($validated);

        return redirect()->back()->with('success', 'Livestock added successfully!');
    }
}
