<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoverPatrolController extends Controller
{
    public function index()
    {
        $patrols = \App\Models\RoverPatrol::with(['shiftTransaction.post'])->latest()->paginate(10);
        return view('rover_patrols.index', compact('patrols'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('rover_patrols.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'patrol_area' => 'required|string',
            'status' => 'required|string',
            'remarks' => 'nullable|string',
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

        \App\Models\RoverPatrol::create([
            'shift_trans_id' => $shiftTrans->id,
            'patrol_area' => $request->patrol_area,
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('rover-patrols.index')->with('success', 'Patrol log recorded successfully.');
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
