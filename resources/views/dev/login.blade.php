@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dev Login</div>

                <div class="card-body">
                    <p>Select a user to login as:</p>
                    <div class="list-group">
                        @foreach($users as $user)
                            <form action="{{ route('dev.login.submit') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <button type="submit" class="list-group-item list-group-item-action">
                                    {{ $user->name }} ({{ $user->role }}) - {{ $user->netid }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
