@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Daily Activities</span>
                    <a href="{{ route('daily-activities.create') }}" class="btn btn-primary btn-sm">New Activity</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Post</th>
                                <th>Type</th>
                                <th>Details</th>
                                <th>Added By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                            <tr>
                                <td>{{ $activity->id }}</td>
                                <td>{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $activity->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $activity->activity_type }}</td>
                                <td>{{ Str::limit($activity->details, 50) }}</td>
                                <td>{{ $activity->user->name }}</td>
                                <td>
                                    <a href="{{ route('daily-activities.show', $activity) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('daily-activities.edit', $activity) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $activities->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
