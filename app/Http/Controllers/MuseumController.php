<?php

namespace App\Http\Controllers;

use App\Models\Museum;
use Illuminate\Http\Request;

class MuseumController extends Controller
{
    public function index()
    {
        $museums = Museum::withCount('exhibitions')->orderBy('name')->get();
        return view('museums.index', compact('museums'));
    }

    public function create()
    {
        return view('museums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Museum::create($request->only('name'));

        return redirect()->route('museums.index')
            ->with('success', 'Museum created successfully.');
    }

    public function edit(Museum $museum)
    {
        return view('museums.edit', compact('museum'));
    }

    public function update(Request $request, Museum $museum)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $museum->update($request->only('name'));

        return redirect()->route('museums.index')
            ->with('success', 'Museum updated successfully.');
    }

    public function destroy(Museum $museum)
    {
        $museum->delete();

        return redirect()->route('museums.index')
            ->with('success', 'Museum deleted successfully.');
    }
}
