@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">New Building Visitor</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('building-visitors.store') }}">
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
                            <label for="visitor_name" class="col-md-4 col-form-label text-md-end">Visitor Name</label>
                            <div class="col-md-6">
                                <input id="visitor_name" type="text" class="form-control @error('visitor_name') is-invalid @enderror" name="visitor_name" required>
                                @error('visitor_name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="visitor_id_info" class="col-md-4 col-form-label text-md-end">ID Info</label>
                            <div class="col-md-6">
                                <input id="visitor_id_info" type="text" class="form-control @error('visitor_id_info') is-invalid @enderror" name="visitor_id_info" required>
                                @error('visitor_id_info')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="company" class="col-md-4 col-form-label text-md-end">Company</label>
                            <div class="col-md-6">
                                <input id="company" type="text" class="form-control @error('company') is-invalid @enderror" name="company">
                                @error('company')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="visit_reason" class="col-md-4 col-form-label text-md-end">Reason for Visit</label>
                            <div class="col-md-6">
                                <input id="visit_reason" type="text" class="form-control @error('visit_reason') is-invalid @enderror" name="visit_reason" required>
                                @error('visit_reason')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="contact_number" class="col-md-4 col-form-label text-md-end">Contact Number</label>
                            <div class="col-md-6">
                                <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number">
                                @error('contact_number')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="work_permit" class="col-md-4 col-form-label text-md-end">Work Permit</label>
                            <div class="col-md-6">
                                <input id="work_permit" type="text" class="form-control @error('work_permit') is-invalid @enderror" name="work_permit">
                                @error('work_permit')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Sign In Visitor
                                </button>
                                <a href="{{ route('building-visitors.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
