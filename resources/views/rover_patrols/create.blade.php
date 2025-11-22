@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">New Rover Patrol Log</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('rover-patrols.store') }}">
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
                            <label for="patrol_area" class="col-md-4 col-form-label text-md-end">Patrol Area</label>
                            <div class="col-md-6">
                                <input id="patrol_area" type="text" class="form-control @error('patrol_area') is-invalid @enderror" name="patrol_area" required>
                                @error('patrol_area')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="status" class="col-md-4 col-form-label text-md-end">Status</label>
                            <div class="col-md-6">
                                <select id="status" class="form-control @error('status') is-invalid @enderror" name="status" required>
                                    <option value="completed">Completed</option>
                                    <option value="issues_found">Issues Found</option>
                                    <option value="skipped">Skipped</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="remarks" class="col-md-4 col-form-label text-md-end">Remarks</label>
                            <div class="col-md-6">
                                <textarea id="remarks" class="form-control @error('remarks') is-invalid @enderror" name="remarks" rows="3"></textarea>
                                @error('remarks')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Save Log
                                </button>
                                <a href="{{ route('rover-patrols.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
