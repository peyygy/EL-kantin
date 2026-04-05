<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Canteen;

class SuperAdminCanteenController extends Controller
{
    /**
     * Display a listing of canteens
     */
    public function index()
    {
        $canteens = Canteen::latest()->paginate(20);
        return view('superadmin.canteens.index', ['canteens' => $canteens]);
    }

    /**
     * Show the form for creating a new canteen
     */
    public function create()
    {
        return view('superadmin.canteens.create');
    }

    /**
     * Store a newly created canteen
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        Canteen::create($validated);
        return redirect()->route('superadmin.canteens.index')->with('success', 'Kantin berhasil ditambahkan.');
    }

    /**
     * Display the specified canteen
     */
    public function show(Canteen $canteen)
    {
        return view('superadmin.canteens.show', ['canteen' => $canteen]);
    }

    /**
     * Show the form for editing the specified canteen
     */
    public function edit(Canteen $canteen)
    {
        return view('superadmin.canteens.edit', ['canteen' => $canteen]);
    }

    /**
     * Update the specified canteen
     */
    public function update(Request $request, Canteen $canteen)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $canteen->update($validated);
        return redirect()->route('superadmin.canteens.index')->with('success', 'Kantin berhasil diperbarui.');
    }

    /**
     * Remove the specified canteen
     */
    public function destroy(Canteen $canteen)
    {
        $canteen->delete();
        return redirect()->route('superadmin.canteens.index')->with('success', 'Kantin berhasil dihapus.');
    }
}
