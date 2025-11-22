<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SpaceCheckController extends Controller
{
    public function index()
    {
        $checks = \App\Models\SpaceCheck::with(['shiftTransaction.post'])->latest()->paginate(10);
        return view('space_checks.index', compact('checks'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('space_checks.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'space_name' => 'required|string',
            'status' => 'required|string',
            'comments' => 'nullable|string',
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

        \App\Models\SpaceCheck::create([
            'shift_trans_id' => $shiftTrans->id,
            'space_name' => $request->space_name,
            'status' => $request->status,
            'comments' => $request->comments,
        ]);

        return redirect()->route('space-checks.index')->with('success', 'Space check recorded successfully.');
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
