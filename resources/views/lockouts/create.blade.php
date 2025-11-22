@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">New Lock-Out</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('lockouts.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="post_id" class="col-md-4 col-form-label text-md-end">Post / Location</label>
                            <div class="col-md-6">
                                <select id="post_id" class="form-control @error('post_id') is-invalid @enderror" name="post_id" required>
                                    <option value="">Select Post</option>
                                    @foreach($posts as $post)
                                        <option value="{{ $post->id }}">{{ $post->name }}</option>
                                    @endforeach
                                </select>
                                @error('post_id')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="room" class="col-md-4 col-form-label text-md-end">Room Number</label>
                            <div class="col-md-6">
                                <input id="room" type="text" class="form-control @error('room') is-invalid @enderror" name="room" required>
                                @error('room')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="requester_name" class="col-md-4 col-form-label text-md-end">Requester Name</label>
                            <div class="col-md-6">
                                <input id="requester_name" type="text" class="form-control @error('requester_name') is-invalid @enderror" name="requester_name" required>
                                @error('requester_name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="requester_netid" class="col-md-4 col-form-label text-md-end">Requester NetID</label>
                            <div class="col-md-6">
                                <input id="requester_netid" type="text" class="form-control @error('requester_netid') is-invalid @enderror" name="requester_netid" required>
                                @error('requester_netid')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="responding_officer_id" class="col-md-4 col-form-label text-md-end">Responding Officer</label>
                            <div class="col-md-6">
                                <select id="responding_officer_id" class="form-control @error('responding_officer_id') is-invalid @enderror" name="responding_officer_id" required>
                                    <option value="">Select Officer</option>
                                    @foreach($officers as $officer)
                                        <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                                    @endforeach
                                </select>
                                @error('responding_officer_id')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="details" class="col-md-4 col-form-label text-md-end">Details</label>
                            <div class="col-md-6">
                                <textarea id="details" class="form-control @error('details') is-invalid @enderror" name="details" rows="3"></textarea>
                                @error('details')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Save Lock-Out
                                </button>
                                <a href="{{ route('lockouts.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
