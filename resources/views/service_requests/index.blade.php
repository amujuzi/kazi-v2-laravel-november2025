@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Service Requests</span>
                    <a href="{{ route('service-requests.create') }}" class="btn btn-primary btn-sm">New Request</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Post</th>
                                <th>Location</th>
                                <th>Issue Type</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $request)
                            <tr>
                                <td>{{ $request->id }}</td>
                                <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $request->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $request->location }}</td>
                                <td>{{ $request->issue_type }}</td>
                                <td>
                                    <span class="badge bg-{{ $request->priority == 'urgent' ? 'danger' : ($request->priority == 'high' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($request->priority) }}
                                    </span>
                                </td>
                                <td>{{ ucfirst($request->status) }}</td>
                                <td>
                                    <a href="{{ route('service-requests.show', $request) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('service-requests.edit', $request) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
