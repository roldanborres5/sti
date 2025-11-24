@extends('layouts.app')
<title>{{ config('', 'Patient Records') }}</title>

@section('content')

    <div class="container border pat">
        <div class="container mt-2">
            <form action="{{ route('search') }}" method="post">
                @csrf
                <table class="table table-borderless">
                    <tr>
                        <td>
                            <div><span class="text-secondary">Client No:</span><input type="text" class="form-control text-uppercase" name="client_no"></div>
                        </td>
                        <td>
                            <div><span class="text-secondary">Firstname:</span><input type="text" class="form-control text-uppercase" name="firstname"></div>
                        </td>
                        <td>
                            <div><span class="text-secondary">Surname:</span><input type="text" class="form-control text-uppercase" name="surname"></div>
                        </td>
                        <td>
                        <button class="btn form-control border fw-bold text-light" type="submit" style="margin-top: 22px; background-color: #FF6684;"><img src="/images/search.svg"> SEARCH</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        @if(isset($result) && $result->isNotEmpty())
            <table class="table table-bordered text-uppercase text-center table-striped">
                <thead>
                    <tr>
                        <th>Client no.</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result->sortByDesc('patient_id')->take(10) as $person)
                        <tr>
                            <td>{{ $person->client_no}}</td>
                            <td>{{ $person->firstname}} {{ $person->surname}}</td>
                            <td>{{ $person->gender}}</td>
                            <td><a href="{{ url('/patient-view/' . $person->client_no) }}" class="nav-link view" style="color: #FF6684;"><img src="/images/clipboard.svg"> View</a></td>
                        </tr>
                    @endforeach
                </tbody>
           </table>
        @elseif(isset($result))
            <p>No results found.</p>
        @endif
    </div>
    <div class="container mt-4">
        <h3 class="p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Patient Below 15 Years Old</h3>
    </div>
    <div class="container border pat">
        <div class="container mt-2">
            <table class="table table-bordered text-uppercase text-center table-striped">
                <thead>
                    <tr>
                        <th>Client no.</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($below15 as $below)
                        <tr>
                            <td>{{ $below->client_no}}</td>
                            <td>{{ $below->firstname}} {{ $below->surname}}</td>
                            <td>{{ $below->age}}</td>
                            <td><a href="{{ url('/patient-view/' . $below->client_no) }}" class="nav-link view" style="color: #FF6684;"><img src="/images/clipboard.svg"> View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection