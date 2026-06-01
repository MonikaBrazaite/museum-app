<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Museum;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    public function index(Request $request)
    {
        $museums = Museum::orderBy('name')->get();
        $selectedMuseum = $request->input('museum_id');

        $exhibitions = Exhibition::with('museum')
            // Filter by selected museum
            ->when($selectedMuseum, function ($query) use ($selectedMuseum) {
                $query->where('museum_id', $selectedMuseum);
            })
            // Sort by date
            ->orderBy('date')
            ->get();

        return view('exhibitions.index', compact('exhibitions', 'museums', 'selectedMuseum'));
    }

    public function create()
    {
        $museums = Museum::orderBy('name')->get();
        return view('exhibitions.create', compact('museums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'museum_id'   => 'required|exists:museums,id',
        ]);

        Exhibition::create($request->only('title', 'description', 'date', 'museum_id'));

        return redirect()->route('exhibitions.index')
            ->with('success', 'Exhibition created successfully.');
    }

    public function edit(Exhibition $exhibition)
    {
        $museums = Museum::orderBy('name')->get();
        return view('exhibitions.edit', compact('exhibition', 'museums'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'museum_id'   => 'required|exists:museums,id',
        ]);

        $exhibition->update($request->only('title', 'description', 'date', 'museum_id'));

        return redirect()->route('exhibitions.index')
            ->with('success', 'Exhibition updated successfully.');
    }

    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();

        return redirect()->route('exhibitions.index')
            ->with('success', 'Exhibition deleted successfully.');
    }
}
