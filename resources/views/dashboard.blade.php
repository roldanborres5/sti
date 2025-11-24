@extends('layouts.app')
<title>{{ config('', 'Dashboard') }}</title>
@section('content')
<body>

    <div class="container border">
        @if(Auth::user()->status===1 || Auth::user()->status===2)
            <div class="container mt-2 d-flex align-items-center justify-content-between">
                <h4>Today's date: {{ now()->format('F j, Y') }}</h4>
                @if(Auth::user()->status===1)
                    <button class="btn mt-3 fw-bold text-light submit" data-bs-toggle="modal" data-bs-target="#verify" style="background-color: #FF6684;"><img src="images/person-plus.svg" alt=""> Verify</button>
                @endif
            </div>
            <div class="d-flex justify-content-around">
                <div class="card mb-5" style="width: 18rem; max-height: 20vh;">
                    <img src="images/person.svg" class="card-img-top mx-auto" alt="Person" style="width: 10vh;">
                    <div class="card-body">
                        <h2>Register Count: <span style="color: #FF6684;">{{ $today_count}}</span></h2>
                    </div>
                </div>
                <div class="card mb-5" style="width: 18rem; max-height: 20vh;">
                    <img src="images/person.svg" class="card-img-top mx-auto" alt="Person" style="width: 10vh;">
                    <div class="card-body">
                        <h2>Treat Count: <span style="color: #FF6684;">{{ $diagnosis_today}}</span></h2>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-around">
                <div class="outer-wrapper">
                <h3>Registered Today</h3>
                    <div class="container custom-shadow rounded mb-5 me-5 table-wrapper">
                        <table class="table table-bordered table-wrapper mt-3">
                            <thead>
                                <tr>
                                    <th>Client Number</th>
                                    <th>Full Name</th>
                                    <th>Gender</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody class="text-uppercase">
                                @foreach ($clienttoday as $client)
                                    <tr>
                                        <td>{{ $client->client_no }}</td>
                                        <td>{{ $client->firstname }} {{ $client->surname }}</td>
                                        <td>{{ $client->gender }}</td>
                                        <td><a href="{{ url('/patient-view/' . $client->client_no) }}" class="nav-link text-primary view"><img src="/images/clipboard.svg"> View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-around">
                <div class="outer-wrapper">
                    <h3>Treated Today</h3>
                    <div class="container custom-shadow rounded mb-5 me-5 table-wrapper">
                        <table class="table table-bordered table-wrapper mt-3">
                            <thead>
                                <tr>
                                    <th>Client Number</th>
                                    <th>Full Name</th>
                                    <th>Gender</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody class="text-uppercase">
                                @foreach ($treattoday as $treat)
                                    <tr>
                                        <td>{{ $treat->client_no }}</td>
                                        <td>{{ $treat->firstname }} {{ $treat->surname }}</td>
                                        <td>{{ $treat->gender }}</td>
                                        <td><a href="{{ url('/patient-view/' . $treat->client_no) }}" class="nav-link text-primary view"><img src="/images/clipboard.svg"> View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-around">
                <div class="outer-wrapper">
                    <h3>Week Patient</h3>
                    <div class="container custom-shadow rounded mb-5 me-5 table-wrapper">
                        <table class="table table-bordered table-wrapper mt-3">
                            <thead>
                                <tr>
                                    <th>Client Number</th>
                                    <th>Full Name</th>
                                    <th>Gender</th>
                                    <th>Visit Date</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody class="text-uppercase">
                                @foreach ($patient as $pat)
                                    <tr>
                                        <td>{{ $pat->client_no }}</td>
                                        <td>{{ $pat->firstname }} {{ $pat->surname }}</td>
                                        <td>{{ $pat->gender }}</td>
                                        <td>{{ $pat->next_date_visit }}</td>
                                        <td><a href="{{ url('/patient-view/' . $pat->client_no) }}" class="nav-link text-primary view"><img src="/images/clipboard.svg"> View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <h3 class="mt-4 mb-3 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Patient Count Report</h3>
            <div class="container">
                <h4 class="mb-3">Type of STI Today's Count</h4>
                <table class="table table-bordered text-center">
                    <thead>
                        <th>Normal</th>
                        <th>Gonorrhea</th>
                        <th>Bacterial Vaginosis</th>
                        <th>Genital Warts</th>
                        <th>Trichomoniasis</th>
                        <th>Vaginal Candidiasis</th>
                        <th>Non Gonococcal Infection</th>
                        <th>Genital Herpes</th>
                        <th>Syphilis</th>
                        <th>Other</th>
                    </thead>
                    <tbody>
                        @foreach ($today_diagnos as $diagnos)
                            <td>{{ $diagnos->normal}}</td>
                            <td>{{ $diagnos->gonorrhea}}</td>
                            <td>{{ $diagnos->bacterial_vaginosis}}</td>
                            <td>{{ $diagnos->genital_warts}}</td>
                            <td>{{ $diagnos->trichomoniasis}}</td>
                            <td>{{ $diagnos->vaginal_candidiasis}}</td>
                            <td>{{ $diagnos->non_gonococcal}}</td>
                            <td>{{ $diagnos->genital_herpes}}</td>
                            <td>{{ $diagnos->yphilis}}</td>
                            <td>{{ $diagnos->others}}</td>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @foreach ($today_clientgrp as $client)
                <div class="container mt-5">
                    <h4 class="mb-3">Client Group Today's Count</h4>
                    <table class="table table-bordered text-center">
                        <thead>
                            <th>RFSW</th>
                            <th>FLSW</th>
                            <th>MSW</th>
                            <th>MSM</th>
                            <th>CLSW</th>
                            <th>TG</th>
                            <th>Referral</th>
                            <th>Outpatient/ Walk in</th>
                        </thead>
                        <tbody>
                                <td>{{ $client->rfsw}}</td>
                                <td>{{ $client->flsw}}</td>
                                <td>{{ $client->msw}}</td>
                                <td>{{ $client->msm}}</td>
                                <td>{{ $client->clsw}}</td>
                                <td>{{ $client->tg}}</td>
                                <td>{{ $client->referral}}</td>
                                <td>{{ $client->outpatient}}</td>
                        </tbody>
                    </table>
                </div>
                <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Out Patient Count</h3>
                <div class="d-flex justify-content-around">
                    <div class="card mt-3" style="width: 18rem; max-height: 25vh;">
                        <img src="images/person-standing.svg" class="card-img-top mx-auto mt-3" alt="Person" style="width: 10vh;">
                        <div class="card-body">
                            <h2>Male: <span style="color: #FF6684;">{{ $client->male}}</span></h2>
                        </div>
                    </div>
                    <div class="card mt-3" style="width: 18rem; max-height: 25vh;">
                        <img src="images/person-standing-dress.svg" class="card-img-top mx-auto mt-3" alt="Person" style="width: 10vh;">
                        <div class="card-body">
                            <h2>Female: <span style="color: #FF6684;">{{ $client->female}}</span></h2>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="container mt-5">
                <h4 class="mb-3">Type of STI Today's Count</h4>
                <table class="table table-bordered text-center">
                    <thead>
                        <th>Normal</th>
                        <th>Gonorrhea</th>
                        <th>Bacterial Vaginosis</th>
                        <th>Genital Warts</th>
                        <th>Trichomoniasis</th>
                        <th>Vaginal Candidiasis</th>
                        <th>Non Gonococcal Infection</th>
                        <th>Genital Herpes</th>
                        <th>Syphilis</th>
                        <th>Other</th>
                    </thead>
                    <tbody>
                        @foreach ($outpat as $gender)
                            <td>{{ $gender->out_normal}}</td>
                            <td>{{ $gender->out_gonorrhea}}</td>
                            <td>{{ $gender->out_vaginosis}}</td>
                            <td>{{ $gender->out_warts}}</td>
                            <td>{{ $gender->out_tri}}</td>
                            <td>{{ $gender->out_candidiasis}}</td>
                            <td>{{ $gender->out_non}}</td>
                            <td>{{ $gender->out_herpes}}</td>
                            <td>{{ $gender->out_syphilis}}</td>
                            <td>{{ $gender->out_other}}</td>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>    
    @if (session('success'))
        <div class="container text-center alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Modal -->
    <div class="modal fade" id="verify" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Verify User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered rounded">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Created At</th>
                                <th>Verify</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($unverified as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at }}</td>
                                    <td>
                                        @if ($user->status === 0)
                                            <a href="{{ route('verify.user', $user->id) }}" class="btn btn-success">Verify</a>
                                        @else
                                            <span class="badge badge-success">Verified</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<script src="{{ url('assets/charts.js')}}"></script>
</body>
@endsection