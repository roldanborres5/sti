@extends('layouts.app')
<title>{{ config('', 'Patient View') }}</title>

@section('content')
<div class="container border rounded-2">

    <!-- Button trigger modal for Record -->
    <button type="button" class="btn mt-4 fw-bolder submit text-light" style="background-color: #FF6684;" data-bs-toggle="modal" data-bs-target="#record">
    Record +
    </button>
    <button type="button" class="btn mt-4 fw-bolder submit text-light float-end" style="background-color: #FF6684;" data-bs-toggle="modal" data-bs-target="#edit">
    Edit <img src="/images/person.svg" alt="">
    </button>
    @if(session('success'))
        <div class="alert alert-success mt-3 container">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mt-3 container">
            {{ session('error') }}
        </div>
    @endif
    @if(isset($patient))
        <div class="container">
            <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684; ">Patient Registration</h3>
            <table class="table table-borderless">
                <tbody>
                    <tr>
                        <td>
                            <div class=""><span class="text-secondary">Client Code:</span><input type="text" value="{{ $patient->client_no }}" class="form-control text-uppercase fw-bold" disabled></div>
                        </td>
                        <td>
                            <div class=""><span class="text-secondary">Client Group:</span><input type="text" value="{{ $patient->client_grp }}" class="form-control text-uppercase fw-bold" disabled></div>
                        </td>
                        <td>
                            <div class=""><span class="text-secondary">Date Registered:</span><input type="text" value="{{ $patient->date_reg }}" class="form-control fw-bold" disabled></div>
                        </td>
                    </tr>
                    <tr>
                        <td><hr></td>
                        <td><hr></td>
                        <td><hr></td>
                        <td><hr></td>
                    </tr>
                    <tr>
                        <td>
                            <div class=""><span class="text-secondary">Surname:</span><input type="text" value="{{ $patient->surname }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">First Name:</span><input type="text" value="{{ $patient->firstname }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Middle Name:</span><input type="text" value="{{ $patient->initial }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Suffix:</span><input type="text" value="{{ $patient->suffix }}" class="form-control text-uppercase fw-bold" disabled></div>
                        </td>
                        <td>
                            <div class=""><span class="text-secondary">Birthdate:</span><input type="text" value="{{ $patient->birthdate }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Age:</span><input type="text" value="{{ $patient->age }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Gender:</span><input type="text" value="{{ $patient->gender }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Civil Status:</span><input type="text" value="{{ $patient->civilstats }}" class="form-control text-uppercase fw-bold" disabled></div>
                        </td>
                        <td>
                            <div class=""><span class="text-secondary">Address:</span><input type="text" value="{{ $patient->barangay }} {{ $patient->street }} {{ $patient->city }} {{ $patient->municipality }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Occupation:</span><input type="text" value="{{ $patient->occupation }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Contact Number:</span><input type="text" value="{{ $patient->contact_num }}" class="form-control text-uppercase fw-bold" disabled></div>
                        </td>
                        <td>
                            <div class=""><span class="text-secondary">Establishment:</span><input type="text" value="{{ $patient->establishment }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Address of Establishment:</span><input type="text" value="{{ $patient->add_establishment }}" class="form-control text-uppercase fw-bold" disabled></div>
                            <div class="mt-2"><span class="text-secondary">Screen Name:</span><input type="text" value="{{ $patient->screen_name }}" class="form-control text-uppercase fw-bold" disabled></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    @if(isset($patreat))
        <div class="container">
            @foreach ($patreat as $item)
                <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">
                    <a href="{{ route('edit-treatment', ['treatment_id' => $item->treatment_id]) }}" class="nav-link">
                        Edit History {{ \Carbon\Carbon::parse($item->date_visit)->format('m/d/Y') }}
                    </a>
                </h3>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Date Visited:</span><input type="date" value="{{ $item->date_visit }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Slide Number:</span><input type="text" value="{{ $item->slide_number }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Type Visit:</span><input type="text" value="{{ $item->type_visit }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Diagnosis:</span><input type="text" value="{{ $item->diagnosis }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Type of STI:</span><input type="text" value="{{ $item->type_sti }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Cervical Smears:</span><input type="text" value="{{ $item->cervical }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Urethral Smears:</span><input type="text" value="{{ $item->urethral }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Viganal Gram Smears:</span><input type="text" value="{{ $item->viganal }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Wet Mounts:</span><input type="text" value="{{ $item->wet }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">RPR:</span><input type="text" value="{{ $item->rpr }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">TPHA/TPPA:</span><input type="text" value="{{ $item->tpha }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Syphilis:</span><input type="text" value="{{ $item->syphilis }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">HIV:</span><input type="text" value="{{ $item->hiv }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Hepatitis:</span><input type="text" value="{{ $item->hepatitis }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Treated:</span><input type="text" value="{{ $item->treated }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Counseled:</span><input type="text" value="{{ $item->counseled }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Referred:</span><input type="text" value="{{ $item->referred }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Next Visit:</span><input type="date" value="{{ $item->next_date_visit }}" class="form-control text-uppercase fw-bold" disabled></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endforeach
        </div>
    @endif
    <!-- Modal Recording Record-->
    <form action=" route {{ 'treatmentReg' }}" method="post" id="treatment">
        @csrf
        <input type="hidden" name="hidden_clientno" value="{{ $patient->client_no }}">
        <div class="modal fade" id="record" tabindex="-1" aria-labelledby="records" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #FF6684;">
                        <h1 class="modal-title fs-5 fw-bold text-light" id="records">Patient Diagnosis</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="background-color: #FFF0F5;">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="text-danger">*</span> <span class="text-secondary">Date Visit:</span><input type="date" name="datevisit" class="form-control" style="width: 38vh;" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="d-flex">
                                        <div>
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Type Visit:</span>
                                            <select name="typevisit" class="form-control text-uppercase" style="width: 10rem;" required>
                                                <option value=" " selected disabled>- VISIT -</option>
                                                <option value="Initial Visit">Initial Visit</option>
                                                <option value="Re-visit">Re-visit</option>
                                            </select>
                                        </div>
                                        <div class="ms-5">
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Diagnosis:</span>
                                            <select name="diagnosis" class="form-control text-uppercase" style="width: 15rem;" required>
                                                <option value="" selected disabled>- DIAGNOSIS -</option>
                                                <option value="Normal">Normal</option>
                                                <option value="Single">Single</option>
                                                <option value="Mixed">Mixed</option>
                                                <option value="Under Treatment">Under Treatment</option>
                                                <option value="Menstrual Period">Menstrual Period</option>
                                            </select>
                                        </div>
                                        <div class="ms-5">
                                            <span class="text-danger">*</span> <span class="text-secondary">Slide Number:</span><input type="text" name="slide_number" class="form-control" required>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="text-danger">*</span>
                                        <span class="text-secondary">Type of STI:</span>
                                        <div class="container d-flex justify-content-around">
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Normal" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Normal
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Gonorrhea" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Gonorrhea
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Bacterial Vaginosis" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Bacterial Vaginosis
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Genital Warts" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Genital Warts
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Trichomoniasis" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Trichomoniasis
                                                </label>
                                            </div>
                                        </div>
                                        <div class="container d-flex justify-content-around">
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Vaginal Candidiasis" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Vaginal Candidiasis
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Non Gonococcal Infection" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Non Gonococcal Infection
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Genital Herpes" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Genital Herpes
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input border-dark" type="checkbox" value="Syphilis" name="typesti[]" style="scale: 1;">
                                                <label class="form-check-label mt-1" for="flexCheckDefault">
                                                    Syphilis
                                                </label>
                                            </div>
                                            <div class="form-check d-flex"> 
                                                <input class="form-check-input border-dark" type="checkbox" value="" id="otherCheck" name="typesti[]"> 
                                                <label class="form-check-label mt-1 ms-1" for="otherCheck">Other</label> 
                                                <input type="text" id="otherInput" class="ms-1" style="display: none; border: none; border-bottom: 1px solid black; border-radius: 4px;"> 
                                                <input type="hidden" id="hiddenOther" name="typesti[]" value="">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <hr>
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td>
                                        <div>
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Cervical Smears:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="cervical" value="yes"  required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="cervical" value="no" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Urethral Smears:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="urethral" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="urethral" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Viganal Gram Smears:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="viganal" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="viganal" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Wet Mounts:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="wet" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="wet" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">RPR:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="rpr" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="rpr" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">TPHA/TPPA:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="tpha" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="tpha" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="text-secondary">Syphilis:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="syphilis" value="Reactive">
                                                <label class="form-check-label mt-1">
                                                    Reactive
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="syphilis" value="Non-Reactive">
                                                <label class="form-check-label mt-1">
                                                    Non-Reactive
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-secondary">HIV:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="hiv" value="Reactive">
                                                <label class="form-check-label mt-1">
                                                    Reactive
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="hiv" value="Non-Reactive">
                                                <label class="form-check-label mt-1">
                                                    Non-Reactive
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-secondary">Hepatitis:</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="hepatitis" value="Reactive">
                                                <label class="form-check-label mt-1">
                                                    Reactive
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="hepatitis" value="Non-Reactive">
                                                <label class="form-check-label mt-1">
                                                    Non-Reactive
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Treated</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="treated" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="treated" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Counseled</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="counseled" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="counseled" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="text-danger">*</span>
                                            <span class="text-secondary">Referred</span>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="referred" value="Yes" required>
                                                <label class="form-check-label mt-1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check d-flex align-items-center">
                                                <input class="form-check-input border-dark me-1" type="radio" name="referred" value="No" required>
                                                <label class="form-check-label mt-1">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="text-secondary">Next Visit:</span>
                                            <input type="date" name="next_date_visit" class="form-control" style="width: 38vh;"> 
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn fw-bold submit text-light" style="background-color: #FF6684;">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- Modal For Editing Patient Info-->
    @if(isset($patient))
        <form action="{{ route('edit.patient', $patient->client_no) }}" method="POST">  
            @csrf
            @method('PUT')
            <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #FF6684;">
                            <h1 class="modal-title fs-5 fw-bold text-light" id="exampleModalLabel">Edit Information</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <input type="hidden" name="pat_id" value="{{ $patient->patient_id }}">
                        <div class="modal-body" style="background-color: #FFF0F5;">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class=""><span class="text-secondary">Client Code:</span><input type="text" name="e_clientno" value="{{ $patient->client_no }}" class="form-control text-uppercase fw-bold"></div>
                                            </td>
                                            <td>
                                                <div class="">
                                                    <span class="text-secondary">Client Group:</span>
                                                    <select class="form-control fw-bold" name="e_clientgroup">
                                                        <option value="RFSW" {{ $patient->client_grp == 'RFSW' ? 'selected' : '' }}>RFSW</option>
                                                        <option value="FLSW" {{ $patient->client_grp == 'FLSW' ? 'selected' : '' }}>FLSW</option>
                                                        <option value="MSW" {{ $patient->client_grp == 'MSW' ? 'selected' : '' }}>MSW</option>
                                                        <option value="MSM" {{ $patient->client_grp == 'MSM' ? 'selected' : '' }}>MSM</option>
                                                        <option value="CLSW" {{ $patient->client_grp == 'CLSW' ? 'selected' : '' }}>CLSW</option>
                                                        <option value="TG" {{ $patient->client_grp == 'TG' ? 'selected' : '' }}>TG</option>
                                                        <option value="Referral" {{ $patient->client_grp == 'Referral' ? 'selected' : '' }}>Referral</option>
                                                        <option value="Outpatient/ Walk in" {{ $patient->client_grp == 'Outpatient/ Walk in' ? 'selected' : '' }}>Outpatient/ Walk in</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                               
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class=""><span class="text-secondary">Surname:</span><input type="text" name="e_surname" value="{{ $patient->surname }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2"><span class="text-secondary">First Name:</span><input type="text" name="e_firstname" value="{{ $patient->firstname }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2"><span class="text-secondary">Middle Name:</span><input type="text" name="e_midname" value="{{ $patient->initial }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2"><span class="text-secondary">Suffix:</span><input type="text" name="e_suffix" value="{{ $patient->suffix }}" class="form-control text-uppercase fw-bold"></div>
                                            </td>
                                            <td>
                                                <div class=""><span class="text-secondary">Birthdate:</span><input type="date" name="e_bday" value="{{ $patient->birthdate }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2"><span class="text-secondary">Age:</span><input type="text" name="e_age" value="{{ $patient->age }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2">
                                                    <span class="text-secondary">Gender:</span>
                                                    <select class="form-control text-uppercase fw-bold" name="e_gender">
                                                        <option value="Male" {{ $patient->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                        <option value="Female" {{ $patient->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                    </select>
                                                </div>
                                                <div class="mt-2">
                                                    <span class="text-secondary">Civil Status:</span>
                                                    <select name="e_civilstatus" class="form-control text-uppercase fw-bold">
                                                        <option value="" selected disabled> -STATUS-</option>
                                                        <option value="Single" {{ $patient->civilstats == 'Single' ? 'selected' : '' }} >Single</option>
                                                        <option value="Married" {{ $patient->civilstats == 'Married' ? 'selected' : '' }} >Married</option>
                                                        <option value="Widow/er" {{ $patient->civilstats == 'Widow/er' ? 'selected' : '' }} >Widow/er</option>
                                                        <option value="Legally Separated/ Divorced" {{ $patient->civilstats == 'Legally Separated/ Divorced' ? 'selected' : '' }} >Legally Separated/ Divorced</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div class=""><span class="text-secondary">Address:</span><input type="text" name="e_address" value="{{ $patient->barangay }} {{ $patient->street }} {{ $patient->city }} {{ $patient->municipality }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2"><span class="text-secondary">Occupation:</span><input type="text" name="e_occupation" value="{{ $patient->occupation }}" class="form-control text-uppercase fw-bold"></div>
                                                <div class="mt-2"><span class="text-secondary">Contact Number:</span><input type="text" name="e_contact" value="{{ $patient->contact_num }}" class="form-control text-uppercase fw-bold"></div>
                                            </td>
                                            <td>
                                                <div class=""><span class="text-secondary">Establishment:</span><input type="text" value="{{ $patient->establishment }}" class="form-control text-uppercase fw-bold" name="e_establishment"></div>
                                                <div class="mt-2"><span class="text-secondary">Address of Establishment:</span><input type="text" value="{{ $patient->add_establishment }}" class="form-control text-uppercase fw-bold" name="e_add_establishment"></div>
                                                <div class="mt-2"><span class="text-secondary">Screen Name:</span><input type="text" value="{{ $patient->screen_name }}" class="form-control text-uppercase fw-bold" name="e_screen_name"></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        <div class="modal-footer" style="background-color: #FFF0F5;">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>  
    @endif
</div>
<script src="{{ url('assets/treatment.js') }}"></script>	
</script>
@endsection