@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Student Guests</span>
                    <a href="{{ route('student-guests.create') }}" class="btn btn-primary btn-sm">New Guest</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Sign In Time</th>
                                <th>Post</th>
                                <th>Host</th>
                                <th>Guest</th>
                                <th>ID Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($guests as $guest)
                            <tr>
                                <td>{{ $guest->id }}</td>
                                <td>{{ $guest->sign_in_time->format('Y-m-d H:i') }}</td>
                                <td>{{ $guest->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $guest->host_name }} ({{ $guest->host_netid }})</td>
                                <td>{{ $guest->guest_name }}</td>
                                <td>{{ $guest->guest_id_type }}</td>
                                <td>{{ $guest->status }}</td>
                                <td>
                                    <a href="{{ route('student-guests.show', $guest) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('student-guests.edit', $guest) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $guests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
