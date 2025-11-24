@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="row mb-3">
                            <h3 class="text-center rounded-2 p-2 fw-bold" style="color: #FF6684;">Registration Form</h3>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex ms-4">
                                <label for="name" class="col-md-3 col-form-label"><img src="images/person.svg" alt=""></label>

                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name') }}" placeholder="Name" required autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 ms-4 d-flex">
                                <label for="name" class="col-md-3 col-form-label"><img src="images/envelope.svg" alt="" ></label>

                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Email" required>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 ms-4 d-flex">
                                <label for="name" class="col-md-3 col-form-label"><img src="images/key.svg" alt=""></label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password" required>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6 ms-4 d-flex">
                            <label for="name" class="col-md-3 col-form-label"><img src="images/key-fill.svg" alt=""></label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="d-flex align-items-center ms-5">
                                <button type="submit" class="btn form-control text-center text-light fw-bold w-75" style="background-color: #FF6684;">
                                    {{ __('Submit') }}
                                </button>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="text-md-center ms-2">
                                @if (Route::has('login'))
                                    <a class="nav-link register-link" href="{{ route('login') }}">{{ __('Registered already? Click here.') }}</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
