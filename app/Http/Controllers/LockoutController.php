<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LockoutController extends Controller
{
    public function index()
    {
        $lockouts = \App\Models\Lockout::with(['shiftTransaction.post', 'respondingOfficer'])->latest()->paginate(10);
        return view('lockouts.index', compact('lockouts'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        $officers = \App\Models\User::where('status', 'active')->get();
        return view('lockouts.create', compact('posts', 'officers'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'room' => 'required|string',
            'requester_name' => 'required|string',
            'requester_netid' => 'required|string',
            'responding_officer_id' => 'required|exists:users,id',
            'details' => 'nullable|string',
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

        \App\Models\Lockout::create([
            'shift_trans_id' => $shiftTrans->id,
            'room' => $request->room,
            'requester_name' => $request->requester_name,
            'requester_netid' => $request->requester_netid,
            'responding_officer_id' => $request->responding_officer_id,
            'details' => $request->details,
        ]);

        return redirect()->route('lockouts.index')->with('success', 'Lockout recorded successfully.');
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
