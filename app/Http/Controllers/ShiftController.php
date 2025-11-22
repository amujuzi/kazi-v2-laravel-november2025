<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = \App\Models\Shift::all();
        return view('shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('shifts.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|unique:shifts,type',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
        ]);

        \App\Models\Shift::create($validated);

        return redirect()->route('shifts.index')->with('success', 'Shift created successfully.');
    }

    public function show(\App\Models\Shift $shift)
    {
        return view('shifts.show', compact('shift'));
    }

    public function edit(\App\Models\Shift $shift)
    {
        return view('shifts.edit', compact('shift'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Shift $shift)
    {
        $validated = $request->validate([
            'type' => 'required|string|unique:shifts,type,' . $shift->id,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
        ]);

        $shift->update($validated);

        return redirect()->route('shifts.index')->with('success', 'Shift updated successfully.');
    }

    public function destroy(\App\Models\Shift $shift)
    {
        $shift->delete();
        return redirect()->route('shifts.index')->with('success', 'Shift deleted successfully.');
    }


}
