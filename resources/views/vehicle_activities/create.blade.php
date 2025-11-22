@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">New Vehicle Activity</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('vehicle-activities.store') }}">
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
                            <label for="vehicle_number" class="col-md-4 col-form-label text-md-end">Vehicle Number</label>
                            <div class="col-md-6">
                                <input id="vehicle_number" type="text" class="form-control @error('vehicle_number') is-invalid @enderror" name="vehicle_number" required>
                                @error('vehicle_number')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="driver_name" class="col-md-4 col-form-label text-md-end">Driver Name</label>
                            <div class="col-md-6">
                                <input id="driver_name" type="text" class="form-control @error('driver_name') is-invalid @enderror" name="driver_name" required>
                                @error('driver_name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="driver_netid" class="col-md-4 col-form-label text-md-end">Driver NetID</label>
                            <div class="col-md-6">
                                <input id="driver_netid" type="text" class="form-control @error('driver_netid') is-invalid @enderror" name="driver_netid" required>
                                @error('driver_netid')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="mileage_start" class="col-md-4 col-form-label text-md-end">Mileage Start</label>
                            <div class="col-md-6">
                                <input id="mileage_start" type="number" class="form-control @error('mileage_start') is-invalid @enderror" name="mileage_start" required>
                                @error('mileage_start')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="mileage_end" class="col-md-4 col-form-label text-md-end">Mileage End</label>
                            <div class="col-md-6">
                                <input id="mileage_end" type="number" class="form-control @error('mileage_end') is-invalid @enderror" name="mileage_end">
                                @error('mileage_end')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="notes" class="col-md-4 col-form-label text-md-end">Notes</label>
                            <div class="col-md-6">
                                <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3"></textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Save Activity
                                </button>
                                <a href="{{ route('vehicle-activities.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
