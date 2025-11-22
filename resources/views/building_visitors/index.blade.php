@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Building Visitors</span>
                    <a href="{{ route('building-visitors.create') }}" class="btn btn-primary btn-sm">New Visitor</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Sign In Time</th>
                                <th>Post</th>
                                <th>Visitor Name</th>
                                <th>Company</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr>
                                <td>{{ $visitor->id }}</td>
                                <td>{{ $visitor->sign_in_time->format('Y-m-d H:i') }}</td>
                                <td>{{ $visitor->shiftTransaction->post->name ?? 'N/A' }}</td>
                                <td>{{ $visitor->visitor_name }}</td>
                                <td>{{ $visitor->company }}</td>
                                <td>{{ $visitor->visit_reason }}</td>
                                <td>{{ $visitor->status }}</td>
                                <td>
                                    <a href="{{ route('building-visitors.show', $visitor) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('building-visitors.edit', $visitor) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $visitors->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
