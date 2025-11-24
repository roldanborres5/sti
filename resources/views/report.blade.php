@extends('layouts.app')
<link rel="stylesheet" href="{{ url('assets/datatables.min.css') }}">
<title>{{ config('', 'Reports') }}</title>
<body>
    @section('content')
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="border pat">
            <form action="{{ route('dateSearch') }}" method="post">
                @csrf
                <div class="container d-flex align-items-center">
                    <div class="">
                        <label for="datestart" class="fw-bold">Start Date</label>
                        <input type="date" name="searchdate" class="form-control" required>
                    </div>
                    <div class="ms-3">
                        <label for="datestart" class="fw-bold">End Date</label>
                        <input type="date" name="searchdate1" class="form-control" required>
                    </div>
                    <div class="mt-4 ms-3">
                        <button type="submit" class="form-control text-light fw-bold" style="background: #FF6684;"> <img src="images/search.svg" alt="">Search</button>
                    </div>
                    <div class="mt-4 ms-auto">
                        
                        <div class="dropdown">
                            <a class="btn dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: #FF6684;">
                                + Add Report
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tally">Tally</a></li>
                                <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalReactive">Reactive</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </form>
            @foreach ($reg_count as $regis)
                <div class="d-flex justify-content-around">
                    <div class="card mt-3" style="width: 18rem; max-height: 25vh;">
                        <img src="images/person-standing.svg" class="card-img-top mx-auto mt-3" alt="Person" style="width: 10vh;">
                        <div class="card-body">
                            <h2>Male Register: <span style="color: #FF6684;">{{ $regis->reg_male}}</span></h2>
                        </div>
                    </div>
                    <div class="card mt-3" style="width: 20rem; max-height: 25vh;">
                        <img src="images/person-standing-dress.svg" class="card-img-top mx-auto mt-3" alt="Person" style="width: 10vh;">
                        <div class="card-body">
                            <h2>Female Register: <span style="color: #FF6684;">{{ $regis->reg_female}}</span></h2>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="container mt-3">
                <h3 class="mt-4 mb-3 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Patient Count Report</h3>

                <h3>Age report for the month of <span style="color:#FF6684;">{{$searchdate}} - {{$searchdate1}}</span></h3>
                <table class="table table-bordered text-center custom-shadow rounded mb-2">
                    <thead>
                        <tr>
                            <th colspan="2">Under 15</th>
                            <th colspan="2">Age 15-17</th>
                            <th colspan="2">Age 18-24</th>
                            <th colspan="2">Age 25-34</th>
                            <th colspan="2">Age 35-44</th>
                            <th colspan="2">Above 45</th>
                            <th colspan="2">Age Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($gender as $count)
                            <tr>
                                <td>Male: {{ $count->male_under15 }}</td>
                                <td>Female: {{ $count->female_under15 }}</td>
                                <td>Male: {{ $count->male_15a17 }}</td>
                                <td>Female: {{ $count->female_15a17 }}</td>
                                <td>Male: {{ $count->male_18a24 }}</td>
                                <td>Female: {{ $count->female_18a24 }}</td>
                                <td>Male: {{ $count->male_25a34 }}</td>
                                <td>Female: {{ $count->female_25a34 }}</td>
                                <td>Male: {{ $count->male_35a44 }}</td>
                                <td>Female: {{ $count->female_35a44 }}</td>
                                <td>Male: {{ $count->male_great45 }}</td>
                                <td>Female: {{ $count->female_great45 }}</td>
                                <td>Male: {{ $count->total_male }}</td>
                                <td>Female: {{ $count->total_female}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="container">
                <h4 class="mb-3">Type of STI {{$searchdate}} - {{$searchdate1}} Count</h4>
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
                    <h4 class="mb-3">Client Group {{$searchdate}} - {{$searchdate1}} Count</h4>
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
                <!-- Table for STI by Client Group -->
                <div class="container mt-5">
                    <h4 class="mb-3">STI by Client Group {{$searchdate}} - {{$searchdate1}} Count</h4>
                    <table class="table table-bordered mt-3" id="myTable">
                        <thead>
                            <tr>
                                <th>Client Group</th>
                                <th>Type of STI</th>
                                <th>Gender Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientsti as $sti)
                                <tr>
                                    <td>{{ $sti->client_grp }}</td>
                                    <td>{{ $sti->type_sti }}</td>
                                    <td>{{ $sti->male_count }} Male, {{ $sti->female_count }} Female</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Charts -->
                <div class="d-flex contianer-fluid">
                    <div class="container d-flex flex-column mb-2 mt-3">
                        <div class="container">
                            <button id="download-pie" class="btn border mb-2 text-light float-end" style="background-color: #FF6684;"> <img src="images/download.svg" alt=""> Download Chart</button>
                        </div>
                        <div class="rounded container border pat" style="height: 80vh; width: 80vh;">
                            <div id="piechart" class="mb-2 ">
                                {!! $piechart->container() !!}
                            </div>
                            {!! $piechart->script() !!}
                        </div>
                    </div>
                    <div class="d-flex flex-column mb-2 mt-3">
                        <div class="container">
                            <button id="download-chart" class="btn border text-light float-end mb-2" style="background-color: #FF6684;"> <img src="images/download.svg" alt=""> Download Chart</button>
                        </div>
                        <div class="container pat" style="height: 85vh; width: 110vh;">
                            <div id="chart" class="border">
                                {!! $chart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end Charts -->
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Out Patient Count</h3>
                </div>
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
                <h4 class="mb-3">Type of STI {{$searchdate}} - {{$searchdate1}} Count</h4>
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
            <!-- Charts -->
            <div class="container">
                <div class="d-flex flex-column mb-2 mt-3">
                    <div class="container">
                        <button id="download-chart1" class="btn border text-light float-end mb-2" style="background-color: #FF6684;">
                            <img src="images/download.svg" alt=""> Download Chart
                        </button>
                    </div>
                    <div class="container pat">
                        <div id="chart1" class="border">
                            {!! $chart1->container() !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Client Registered: {{$searchdate2}} - {{$searchdate3}}</h3>
                </div>
                <table class="table border table-bordered" id="register">
                    <thead>
                        <tr>
                            <th>Client Number</th>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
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
            <div class="container">
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Client Treated: {{$searchdate2}} - {{$searchdate3}}</h3>
                </div>
                <table class="table border table-bordered" id="treated">
                    <thead>
                        <tr>
                            <th>Slide number</th>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($treattoday as $treat)
                            <tr>
                                <td>{{ $treat->slide_number }}</td>
                                <td>{{ $treat->firstname }} {{ $treat->surname }}</td>
                                <td>{{ $treat->gender }}</td>
                                <td><a href="{{ url('/patient-view/' . $treat->client_no) }}" class="nav-link text-primary view"><img src="/images/clipboard.svg"> View</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="container">
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Establishment Count</h3>
                </div>
                <table class="table border table-bordered" id="estabtable">
                    <thead>
                        <th>Establishment Name</th>
                        <th>Establishment Count</th>
                        <th>View</th>
                    </thead>
                    <tbody>
                        @foreach($estabCount as $estab)
                            <tr>
                                <td>{{ $estab -> establishment }}</td>
                                <td>{{ $estab -> estab_count }}</td>
                                <td>
                                    <button type="button" class="btn view-customers text-light" style="background: #FF6684;" data-bs-toggle="modal" data-bs-target="#customerModal" data-establishment="{{ $estab->establishment }}">
                                        View
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Customers from <span id="modal-establishment"></span></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-customer-list">
                                        <!-- Customer data will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 mb-5">
                <a href="{{ route('export.tally.csv', ['searchdate' => request('searchdate')]) }}" class="btn float-end text-light " style="background-color: #FF6684;">Export Tally to CSV</a>
            </div>
            <div class="d-flex">
                <div class="container">
                    <!-- HIV Table-->
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">HIV Tally</h3>
                    <table class="table table-bordered container table-striped">
                        <thead >
                            <tr >
                                <th>Date</th>
                                <th>Category</th>
                                <th>MSM</th>
                                <th>TGW</th>
                                <th>M</th>
                                <th>F</th>
                                <th>FSW</th>
                                <th>PREG</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tally as $row)
                                @if($row->category == "HIV")
                                <tr>
                                    <td>{{ $row->tally_date }}</td>
                                    <td>{{ $row->category }}</td>
                                    <td>{{ $row->MSM }}</td>
                                    <td>{{ $row->TGW }}</td>
                                    <td>{{ $row->M }}</td>
                                    <td>{{ $row->F }}</td>
                                    <td>{{ $row->FSW }}</td>
                                    <td>{{ $row->PREG }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="container">
                    <!-- HIV Table-->
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684; ">HIV Reactive</h3>
                    <table class="table table-bordered container table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Reactive</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Address</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reactive as $row)
                                @if($row->react_type == "HIV")
                                <tr>
                                    <td>{{ $row->reactive_date }}</td>
                                    <td>{{ $row->react_type }}</td>
                                    <td>{{ $row->reactive }}</td>
                                    <td>{{ $row->age }}</td>
                                    <td>{{ $row->gender }}</td>
                                    <td>{{ $row->address }}</td>
                                    <td>{{ $row->remarks }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex">
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684; ">Hepatitis Tally</h3>
                    <!-- Hepatitis -->
                    <table class="table table-bordered container table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>MSM</th>
                                <th>TGW</th>
                                <th>M</th>
                                <th>F</th>
                                <th>FSW</th>
                                <th>PREG</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tally as $row)
                                @if($row->category == "HBsAg")
                                <tr>
                                    <td>{{ $row->tally_date }}</td>
                                    <td>{{ $row->category }}</td>
                                    <td>{{ $row->MSM }}</td>
                                    <td>{{ $row->TGW }}</td>
                                    <td>{{ $row->M }}</td>
                                    <td>{{ $row->F }}</td>
                                    <td>{{ $row->FSW }}</td>
                                    <td>{{ $row->PREG }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684; ">Hepatitis Reactive</h3>
                    <!-- Hepatitis -->
                    <table class="table table-bordered container table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Reactive</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Address</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reactive as $row)
                                @if($row->react_type == "HBsAg")
                                <tr>
                                    <td>{{ $row->reactive_date }}</td>
                                    <td>{{ $row->react_type }}</td>
                                    <td>{{ $row->reactive }}</td>
                                    <td>{{ $row->age }}</td>
                                    <td>{{ $row->gender }}</td>
                                    <td>{{ $row->address }}</td>
                                    <td>{{ $row->remarks }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex">
                <div class="container">
                    <!-- Syphilis -->
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684; ">Syphilis Tally</h3>
                    <table class="table table-bordered container table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>MSM</th>
                                <th>TGW</th>
                                <th>M</th>
                                <th>F</th>
                                <th>FSW</th>
                                <th>PREG</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tally as $row)
                                @if($row->category == "Syphilis")
                                <tr>
                                    <td>{{ $row->tally_date }}</td>
                                    <td>{{ $row->category }}</td>
                                    <td>{{ $row->MSM }}</td>
                                    <td>{{ $row->TGW }}</td>
                                    <td>{{ $row->M }}</td>
                                    <td>{{ $row->F }}</td>
                                    <td>{{ $row->FSW }}</td>
                                    <td>{{ $row->PREG }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="container">
                    <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684; ">Syphilis Reactive</h3>
                    <!-- Hepatitis -->
                    <table class="table table-bordered container table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Reactive</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Address</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reactive as $row)
                                @if($row->react_type == "Syphilis")
                                <tr>
                                    <td>{{ $row->reactive_date }}</td>
                                    <td>{{ $row->react_type }}</td>
                                    <td>{{ $row->reactive }}</td>
                                    <td>{{ $row->age }}</td>
                                    <td>{{ $row->gender }}</td>
                                    <td>{{ $row->address }}</td>
                                    <td>{{ $row->remarks }}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Modal Tally -->
        <form action="{{ route('tally') }}" method="post">
            @csrf
            <div class="modal fade" id="tally" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #FF6684;">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Daily Tally</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <button type="button" class="btn btn-md btn-primary" onclick="addFields()">Add+</button>
                            <button type="button" class="btn btn-md btn-warning ms-3" id="removeInputBtn">Remove -</button>
                        </div>
                        <div id="container" class="container mb-2">
                            <table class="table container table-bordered">
                                <tr>
                                    <th style="width: 20%;">Date</th>
                                    <th style="width: 20%;">Category</th>
                                    <th style="width: 20%;">Type</th>
                                    <th style="width: 20%;">Tally</th>
                                </tr>
                            </table>
                        </div>
                        <input type="hidden" id="count" name="count" value="0">
                        <div class="modal-footer">
                            <button type="submit" class="btn" style="background-color: #FF6684;">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- Modal Reactive -->
        <form action="{{ route('reactive') }}" method="POST">
            @csrf
            <div class="modal fade" id="modalReactive" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #FF6684;">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Reactive Report</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <button type="button" class="btn btn-md btn-primary" onclick="addReactive()">Add+</button>
                            <button type="button" class="btn btn-md btn-warning ms-3" id="removeInputBtn2">Remove -</button>
                        </div>
                        <div id="reactiveContainer" class="container mb-2">
                            <table class="table container table-bordered">
                                <tr>
                                    <th style="width: 14%;">Date</th>
                                    <th style="width: 14%;">Reactive</th>
                                    <th style="width: 15%;">Type</th>
                                    <th style="width: 14%;">Age</th>
                                    <th style="width: 14%;">Gender</th>
                                    <th style="width: 15%;">Address</th>
                                    <th style="width: 20%;">Remarks</th>
                                </tr>
                            </table>
                        </div>
                        <input type="hidden" id="count2" name="count2" value="0">
                        <div class="modal-footer">
                            <button type="submit" class="btn" style="background-color: #FF6684;">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <script src="{{ url('assets/reportscript.js') }}"></script>
        <script src="{{ url('assets/charts.js') }}"></script>
        {!! $chart->script() !!}
        {!! $chart1->script() !!}
    @endsection
</body>
<script src="{{ url('assets/jquery-3.6.0.min.js') }}"></script>
<script src="{{ url('assets/datatables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.view-customers').click(function() {
            var establishment = $(this).data('establishment');
            $('#modal-establishment').text(establishment);

            $.ajax({
                url: "{{ route('viewPatient') }}",
                type: 'GET',
                data: { establishment: establishment },
                success: function(response) {
                    var customerList = '';
                    $.each(response.patient, function(index, customer) {
                        customerList += '<tr>';
                        customerList += '<td><a href="patient-view/' + customer.client_no + '">' + customer.client_no + '</a></td>';
                        customerList += '<td>' + customer.surname + ', ' + customer.firstname + '</td>';
                        customerList += '</tr>';
                    });
                    $('#modal-customer-list').html(customerList);
                }
            });
        });
    });

    $(document).ready(function() {
        $('#myTable').DataTable();
    });
    $(document).ready(function() {
        $('#estabtable').DataTable();
    });
    $(document).ready(function() {
        $('#register').DataTable();
    });
    $(document).ready(function() {
        $('#treated').DataTable();
    });
</script>