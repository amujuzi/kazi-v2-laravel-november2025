@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">New Daily Activity</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('daily-activities.store') }}">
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
                            <label for="activity_type" class="col-md-4 col-form-label text-md-end">Activity Type</label>
                            <div class="col-md-6">
                                <select id="activity_type" class="form-control @error('activity_type') is-invalid @enderror" name="activity_type" required>
                                    <option value="">Select Type</option>
                                    <option value="Routine Check">Routine Check</option>
                                    <option value="Incident">Incident</option>
                                    <option value="Maintenance">Maintenance</option>
                                    <option value="Other">Other</option>
                                </select>
                                @error('activity_type')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="details" class="col-md-4 col-form-label text-md-end">Details</label>
                            <div class="col-md-6">
                                <textarea id="details" class="form-control @error('details') is-invalid @enderror" name="details" required rows="4"></textarea>
                                @error('details')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Save Activity
                                </button>
                                <a href="{{ route('daily-activities.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
