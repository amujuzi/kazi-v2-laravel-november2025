@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">New Student Guest</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('student-guests.store') }}">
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
                            <label for="host_name" class="col-md-4 col-form-label text-md-end">Host Name</label>
                            <div class="col-md-6">
                                <input id="host_name" type="text" class="form-control @error('host_name') is-invalid @enderror" name="host_name" required>
                                @error('host_name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="host_netid" class="col-md-4 col-form-label text-md-end">Host NetID</label>
                            <div class="col-md-6">
                                <input id="host_netid" type="text" class="form-control @error('host_netid') is-invalid @enderror" name="host_netid" required>
                                @error('host_netid')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="guest_name" class="col-md-4 col-form-label text-md-end">Guest Name</label>
                            <div class="col-md-6">
                                <input id="guest_name" type="text" class="form-control @error('guest_name') is-invalid @enderror" name="guest_name" required>
                                @error('guest_name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="guest_id_type" class="col-md-4 col-form-label text-md-end">Guest ID Type</label>
                            <div class="col-md-6">
                                <select id="guest_id_type" class="form-control @error('guest_id_type') is-invalid @enderror" name="guest_id_type" required>
                                    <option value="">Select Type</option>
                                    <option value="Emirates ID">Emirates ID</option>
                                    <option value="Passport">Passport</option>
                                    <option value="Driver License">Driver License</option>
                                    <option value="Other">Other</option>
                                </select>
                                @error('guest_id_type')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="guest_id_number" class="col-md-4 col-form-label text-md-end">Guest ID Number</label>
                            <div class="col-md-6">
                                <input id="guest_id_number" type="text" class="form-control @error('guest_id_number') is-invalid @enderror" name="guest_id_number" required>
                                @error('guest_id_number')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Sign In Guest
                                </button>
                                <a href="{{ route('student-guests.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
