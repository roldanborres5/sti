@extends('layouts.app')
<title>{{ config('', 'Group') }}</title>
<link rel="stylesheet" href="{{ url('assets/datatables.min.css') }}">
@section('content')
    <div class="container border pat">
        <div class="container mt-2">
            <form action="{{ route('groupsearch') }}" method="post">
                @csrf
                <table class="table table-borderless">
                    <tr>
                        <td>
                            <div>
                                <span class="text-secondary">Client Group:</span>
                                <select class="form-control" name="clientgroup" required >
									<option value=" " disabled selected>- GROUP -</option>
									<option value="RFSW" {{ old('clientgroup') == 'RFSW' ? 'selected' : '' }}>RFSW</option>
									<option value="FLSW" {{ old('clientgroup') == 'FLSW' ? 'selected' : '' }}>FLSW</option>
									<option value="MSW" {{ old('clientgroup') == 'MSW' ? 'selected' : '' }}>MSW</option>
									<option value="MSM" {{ old('clientgroup') == 'MSM' ? 'selected' : '' }}>MSM</option>
									<option value="CLSW" {{ old('clientgroup') == 'CLSW' ? 'selected' : '' }}>CLSW</option>
									<option value="TG" {{ old('clientgroup') == 'TG' ? 'selected' : '' }}>TG</option>
									<option value="Referral" {{ old('clientgroup') == 'Referral' ? 'selected' : '' }}>Referral</option>
									<option value="Outpatient/ Walk in" {{ old('clientgroup') == 'Outpatient/ Walk in' ? 'selected' : '' }}>Outpatient/ Walk in</option>
								</select>
                            </div>
                        </td>
                        <td>
                            <div>
                                <span class="text-secondary">Type of STI:</span>
                                <select class="form-control" name="typesti" required >
									<option value=" " disabled selected>- GROUP -</option>
									<option value="Normal" {{ old('type_sti') == 'Normal' ? 'selected' : '' }}>Normal</option>
									<option value="Gonorrhea" {{ old('type_sti') == 'Gonorrhea' ? 'selected' : '' }}>Gonorrhea</option>
									<option value="Bacterial Vaginosis" {{ old('type_sti') == 'Bacterial Vaginosis' ? 'selected' : '' }}>Bacterial Vaginosis</option>
									<option value="Genital Warts" {{ old('type_sti') == 'Genital Warts' ? 'selected' : '' }}>Genital Warts</option>
									<option value="Trichomoniasis" {{ old('type_sti') == 'Trichomoniasis' ? 'selected' : '' }}>Trichomoniasis</option>
									<option value="Vaginal Candidiasis" {{ old('type_sti') == 'Vaginal Candidiasis' ? 'selected' : '' }}>Vaginal Candidiasis</option>
									<option value="Referral" {{ old('type_sti') == 'Referral' ? 'selected' : '' }}>Referral</option>
									<option value="Genital Herpes" {{ old('type_sti') == 'Genital Herpes' ? 'selected' : '' }}>Genital Herpes</option>
									<option value="Syphilis" {{ old('type_sti') == 'Syphilis' ? 'selected' : '' }}>Syphilis</option>
									<option value="Non Gonococcal Infection" {{ old('type_sti') == 'Non Gonococcal Infection' ? 'selected' : '' }}>Non Gonococcal Infection</option>
									<option value="Other" {{ old('type_sti') == 'Other' ? 'selected' : '' }}>Other</option>
								</select>
                            </div>
                        </td>
                        <td>
                        <button class="btn form-control border fw-bold text-light" type="submit" style="margin-top: 22px; background-color: #FF6684;"><img src="/images/search.svg"> SEARCH</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        <table class="table border table-bordered" id="estabtable">
            <thead>
                <tr>
                    <th>Client no.</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Group</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($view as $person)
                    <tr>
                        <td>{{ $person->client_no}}</td>
                        <td>{{ $person->firstname}} {{ $person->surname}}</td>
                        <td>{{ $person->gender}}</td>
                        <td>{{ $person->client_grp}} - {{$person->type_sti}}</td>
                        <td><a href="{{ url('/patient-view/' . $person->client_no) }}" class="nav-link view" style="color: #FF6684;"><img src="/images/clipboard.svg"> View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script src="{{ url('assets/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ url('assets/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#estabtable').DataTable();
        });
    </script>
@endsection
