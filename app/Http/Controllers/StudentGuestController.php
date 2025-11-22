<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentGuestController extends Controller
{
    public function index()
    {
        $guests = \App\Models\StudentGuest::with(['shiftTransaction.post'])->latest()->paginate(10);
        return view('student_guests.index', compact('guests'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('student_guests.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'host_name' => 'required|string',
            'host_netid' => 'required|string',
            'guest_name' => 'required|string',
            'guest_id_type' => 'required|string',
            'guest_id_number' => 'required|string',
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

        \App\Models\StudentGuest::create([
            'shift_trans_id' => $shiftTrans->id,
            'host_name' => $request->host_name,
            'host_netid' => $request->host_netid,
            'guest_name' => $request->guest_name,
            'guest_id_type' => $request->guest_id_type,
            'guest_id_number' => $request->guest_id_number,
            'sign_in_time' => now(),
            'status' => 'signed_in',
        ]);

        return redirect()->route('student-guests.index')->with('success', 'Guest signed in successfully.');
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
