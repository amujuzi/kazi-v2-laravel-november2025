@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Lock-Outs</span>
                    <a href="{{ route('lockouts.create') }}" class="btn btn-primary btn-sm">New Lock-Out</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Post</th>
                                <th>Room</th>
                                <th>Requester</th>
                                <th>Responding Officer</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lockouts as $lockout)
                            <tr>
                                <td>{{ $lockout->id }}</td>
                                <td>{{ $lockout->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $lockout->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $lockout->room }}</td>
                                <td>{{ $lockout->requester_name }} ({{ $lockout->requester_netid }})</td>
                                <td>{{ $lockout->respondingOfficer->name }}</td>
                                <td>
                                    <a href="{{ route('lockouts.show', $lockout) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('lockouts.edit', $lockout) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $lockouts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
