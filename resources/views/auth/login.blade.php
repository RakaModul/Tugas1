@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Login Sistem</h5>
                <form method="POST" action="{{ route('login.process') }}">@csrf
                    <input class="form-control mb-2" name="email" type="email" placeholder="Email">
                    <input class="form-control mb-3" name="password" type="password" placeholder="Password">
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
