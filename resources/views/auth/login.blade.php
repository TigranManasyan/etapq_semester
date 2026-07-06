@extends('layouts.app')

@section('title', 'Մուտք գործել')

@section('content')
<h3 class="text-center mt-4">ԵԹԱՊՔ ստուգման գրքույկների <br> և ամփոփագրերի կառավարման համակարգ</h3>
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title mb-4 text-center">Մուտք գործել</h4>
                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Էլ. փոստ</label>
                        <input type="email" id="email" name="email" required autofocus
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Գաղտնաբառ</label>
                        <input type="password" id="password" name="password" required
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Հիշել</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Մուտք գործել</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
