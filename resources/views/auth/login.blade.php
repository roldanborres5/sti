@extends('layouts.app')

@section('content')
<body class="loginbody">
    
<div class="container">
    <div class="row justify-content-center rounded-2">
        <div class="col-md-12">
            <div class="card-body d-flex justify-content-around">
                <form method="POST" action="{{ route('login') }}" class="container rounded-2">
                    @csrf
                    <div class="row mb-3 d-flex flex-column offset-md-2 container">
                        <div>
                        @if (session('error'))
                            <div class="alert alert-danger w-75">
                                {{ session('error') }}
                            </div>
                        @endif
                            <label for="email" class="col-md-4 col-form-label text-secondary mt-5">{{ __('Email Address') }}</label>
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 d-flex flex-column offset-md-2 container ">
                        <label for="password" class="col-md-4 col-form-label text-secondary">{{ __('Password') }}</label>
                        <div class="col-md-6">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 offset-md-3">
                            <button type="submit" class="btn form-control text-light fs-5" style="background-color: #FF6684; margin-left: -1.3vh;">
                                {{ __('Login') }}
                            </button>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="text-md-center" style="margin-left: -1.3vh;">
                            @if (Route::has('register'))
                                <a class="nav-link register-link mb-5" href="{{ route('register') }}">{{ __('Not Registred yet? Click here.') }}</a>
                            @endif
                        </div>
                    </div>
                </form>
                <div class="container">
                    <img src="images/image.png" alt="" style="border-radius: 30px; height: 80vh; width: 90vh;">
                </div>
            </div>
        </div>
    </div>
</div>
</body>

@endsection
