<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleActivityController extends Controller
{
    public function index()
    {
        $activities = \App\Models\VehicleActivity::with(['shiftTransaction.post'])->latest()->paginate(10);
        return view('vehicle_activities.index', compact('activities'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('vehicle_activities.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'vehicle_number' => 'required|string',
            'driver_name' => 'required|string',
            'driver_netid' => 'required|string',
            'mileage_start' => 'required|integer',
            'mileage_end' => 'nullable|integer|gte:mileage_start',
            'notes' => 'nullable|string',
        ]);

        $shiftTrans = \App\Models\ShiftTransaction::firstOrCreate(
            [
                'post_id' => $request->post_id,
                'date' => now()->toDateString(),
                'status' => 'open'
            ],
            [
                'shift_id' => 1,
                'officer_id' => auth()->id(),
            ]
        );

        \App\Models\VehicleActivity::create([
            'shift_trans_id' => $shiftTrans->id,
            'vehicle_number' => $request->vehicle_number,
            'driver_name' => $request->driver_name,
            'driver_netid' => $request->driver_netid,
            'mileage_start' => $request->mileage_start,
            'mileage_end' => $request->mileage_end,
            'notes' => $request->notes,
        ]);

        return redirect()->route('vehicle-activities.index')->with('success', 'Vehicle activity recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
