@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Rover Patrol Logs</span>
                    <a href="{{ route('rover-patrols.create') }}" class="btn btn-primary btn-sm">New Log</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Post</th>
                                <th>Patrol Area</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($patrols as $patrol)
                            <tr>
                                <td>{{ $patrol->id }}</td>
                                <td>{{ $patrol->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $patrol->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $patrol->patrol_area }}</td>
                                <td>
                                    <span class="badge bg-{{ $patrol->status == 'issues_found' ? 'danger' : ($patrol->status == 'skipped' ? 'warning' : 'success') }}">
                                        {{ ucfirst(str_replace('_', ' ', $patrol->status)) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($patrol->remarks, 50) }}</td>
                                <td>
                                    <a href="{{ route('rover-patrols.show', $patrol) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('rover-patrols.edit', $patrol) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $patrols->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
