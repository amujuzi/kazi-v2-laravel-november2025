@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Space Checks</span>
                    <a href="{{ route('space-checks.create') }}" class="btn btn-primary btn-sm">New Check</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Post</th>
                                <th>Space Name</th>
                                <th>Status</th>
                                <th>Comments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($checks as $check)
                            <tr>
                                <td>{{ $check->id }}</td>
                                <td>{{ $check->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $check->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $check->space_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $check->status == 'issue_found' ? 'danger' : ($check->status == 'unlocked' ? 'warning' : 'success') }}">
                                        {{ ucfirst(str_replace('_', ' ', $check->status)) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($check->comments, 50) }}</td>
                                <td>
                                    <a href="{{ route('space-checks.show', $check) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('space-checks.edit', $check) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $checks->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
