<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DailyActivityController extends Controller
{
    public function index()
    {
        $activities = \App\Models\DailyActivity::with(['user', 'shiftTransaction.post'])->latest()->paginate(10);
        return view('daily_activities.index', compact('activities'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('daily_activities.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'activity_type' => 'required|string',
            'details' => 'required|string',
        ]);

        // Logic to find or create current shift transaction
        // For simplicity, we'll create a dummy one or find the latest open one for this post
        
        $shiftTrans = \App\Models\ShiftTransaction::firstOrCreate(
            [
                'post_id' => $request->post_id,
                'date' => now()->toDateString(),
                'status' => 'open'
            ],
            [
                'shift_id' => 1, // Default to first shift for now
                'officer_id' => auth()->id(),
            ]
        );

        \App\Models\DailyActivity::create([
            'shift_trans_id' => $shiftTrans->id,
            'user_id' => auth()->id(),
            'activity_type' => $request->activity_type,
            'details' => $request->details,
        ]);

        return redirect()->route('daily-activities.index')->with('success', 'Activity created successfully.');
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
