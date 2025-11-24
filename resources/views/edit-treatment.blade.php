@extends('layouts.app')
<title>{{ config('', 'Edit Treatment') }}</title>
@section('content')

    @if(session('success'))
        <div class="alert alert-success mt-3 container">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-success mt-3 container">
            {{ session('error') }}
        </div>
    @endif
    @if($treatment)
        <div class="container" >
            <button class="btn" style="background-color: #FF6684;">
                <a href="{{ route('patient-view', ['client_treatment_no' => $treatment->client_treatment_no]) }}" class="nav-link text-light"><- Back</a>
            </button>
        </div>
        <form action="{{ route('edit.treatment', ['treatment_id' => $treatment->treatment_id]) }}" method="post">
            @csrf
            @method('PUT')
            <input type="hidden" name="treatment_id" value="{{ $treatment->treatment_id}}">
            <div class="container">
                <h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">
                    History {{ \Carbon\Carbon::parse($treatment->date_visit)->format('m/d/Y') }}
                </h3>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Date Visited:</span><input required type="date" name="e_date" style="width: 15rem;" value="{{ $treatment->date_visit }}" class="form-control text-uppercase"></div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Slide Number:</span><input type="text" value="{{ $treatment->slide_number }}" class="form-control text-uppercase fw-bold" name="e_slide_number">
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Type Visit:</span>
                                    <select name="e_typevisit" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="Initial Visit"{{ $treatment->type_visit == 'Initial Visit' ? 'selected' : '' }}>Initial Visit</option>
                                        <option value="Re-visit"{{ $treatment->type_visit == 'Re-visit' ? 'selected' : '' }}>Re-visit</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Diagnosis:</span>
                                    <select name="e_diagnosis" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="Normal" {{ $treatment->diagnosis == 'Initial Visit' ? 'selected' : '' }}>Normal</option>
                                        <option value="Single" {{ $treatment->diagnosis == 'Single' ? 'selected' : '' }}>Single</option>
                                        <option value="Mixed" {{ $treatment->diagnosis == 'Mixed' ? 'selected' : '' }}>Mixed</option>
                                        <option value="Under Treatment" {{ $treatment->diagnosis == 'Under Treatment' ? 'selected' : '' }}>Under Treatment</option>
                                        <option value="Menstrual Period" {{ $treatment->diagnosis == 'Menstrual Period' ? 'selected' : '' }}>Menstrual Period</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <table>
                    <tbody>
                        <tr>
                            <td>
                                <span class="text-danger">*</span>
                                <span class="text-secondary">Type of STI:</span>
                                <div class="container d-flex">
                                    <div class="container row justify-content-around">
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Normal" name="e_typesti[]" style="scale: 1;" @if(in_array('Normal', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Normal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Gconorrhea" name="e_typesti[]" style="scale: 1;" @if(in_array('Gconorrhea', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Gconorrhea
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Bacterial Vaginosis" name="e_typesti[]" style="scale: 1;" @if(in_array('Bacterial Vaginosis', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Bacterial Vaginosis
                                            </label>
                                        </div>
                                    </div>
                                    <div class="container row justify-content-around">
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Genital Warts" name="e_typesti[]" style="scale: 1;" @if(in_array('"Genital Warts', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Genital Warts
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Tricomoniasis" name="e_typesti[]" style="scale: 1;" @if(in_array('Tricomoniasis', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Tricomoniasis
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Syphilis" name="e_typesti[]" style="scale: 1;" @if(in_array('Syphilis', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Syphilis
                                            </label>
                                        </div>
                                    </div>
                                    <div class="container row justify-content-around">
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Vaginal Candidiasis" name="e_typesti[]" style="scale: 1;" @if(in_array('Vaginal Candidiasis', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Vaginal Candidiasis
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Non Gonococcal Infection" name="e_typesti[]" style="scale: 1;" @if(in_array('Non Gonococcal Infection', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Non Gonococcal Infection
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Genital Herpes" name="e_typesti[]" style="scale: 1;" @if(in_array('Genital Herpes', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Genital Herpes
                                            </label>
                                        </div>
                                    </div>
                                    <div class="container row justify-content-around">
                                        <div class="form-check">
                                            <input class="form-check-input border-dark" type="checkbox" value="Syphilis" name="e_typesti[]" style="scale: 1;" @if(in_array('Syphilis', $exist)) checked @endif>
                                            <label class="form-check-label mt-1" for="flexCheckDefault">
                                                Syphilis
                                            </label>
                                        </div>
                                        @php
                                            $otherExists = false;
                                            $otherValue = '';

                                            foreach ($exist as $condition) {
                                                if (strpos($condition, 'Other: ') === 0) {
                                                    $otherExists = true;
                                                    $otherValue = str_replace('Other: ', '', $condition);
                                                    break;
                                                }
                                            }
                                        @endphp
                                        <div class="form-check d-flex">
                                            <input class="form-check-input border-dark" type="checkbox" value="Other: " id="otherCheck" name="e_typesti[]"
                                                @if($otherExists) checked @endif>
                                            <label class="form-check-label mt-1 ms-1" for="otherCheck">Other</label>
                                            <input type="text" id="otherText" name="other_typesti" class="ms-1"
                                                style="display: @if($otherExists) block @else none @endif; border: none; border-bottom: 1px solid black; border-radius: 4px;"
                                                value="{{ $otherValue }}">
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Cervical: </span>
                                    <select name="e_cervical" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="yes" {{ $treatment->cervical == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ $treatment->cervical == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                <span class="text-secondary">Urethral Smears: </span>
                                    <select name="e_urethral" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="Yes" {{ $treatment->urethral == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ $treatment->urethral == 'No' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Viganal Gram Smears: </span>
                                        <select name="e_viganal" class="form-control text-uppercase" style="width: 15rem;" required>
                                            <option value="Yes" {{ $treatment->viganal == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ $treatment->viganal == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>
                                <div class=""><span class="text-secondary">Wet Mounts:</span><input name="e_wets" required type="text" value="{{ $treatment->wet }}" class="form-control text-uppercase"></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">RPR:</span><input name="e_rpr" required type="text" value="{{ $treatment->rpr }}" class="form-control text-uppercase"></div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">TPHA/TPPA:</span><input name="e_tpha" required type="text" value="{{ $treatment->tpha }}" class="form-control text-uppercase"></div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Syphilis:</span>
                                    <select name="e_syphilis" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="Reactive" {{ $treatment->syphilis == 'Reactive' ? 'selected' : '' }}>Reactive</option>
                                        <option value="Non-Reactive" {{ $treatment->syphilis == 'Non-Reactive' ? 'selected' : '' }}>Non-Reactive</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">HIV:</span>
                                    <select name="e_hiv" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="Reactive" {{ $treatment->hiv == 'Reactive' ? 'selected' : '' }}>Reactive</option>
                                        <option value="Non-Reactive" {{ $treatment->hiv == 'Non-Reactive' ? 'selected' : '' }}>Non-Reactive</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Hepatitis:</span>
                                    <select name="e_hepatitis" class="form-control text-uppercase" style="width: 15rem;" required>
                                        <option value="Reactive" {{ $treatment->hepatitis == 'Reactive' ? 'selected' : '' }}>Reactive</option>
                                        <option value="Non-Reactive" {{ $treatment->hepatitis == 'Non-Reactive' ? 'selected' : '' }}>Non-Reactive</option>
                                    </select>
                                </div>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Treated: </span>
                                        <select name="e_treated" class="form-control text-uppercase" style="width: 15rem;" required>
                                            <option value="Yes" {{ $treatment->treated == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ $treatment->treated == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Counseled: </span>
                                        <select name="e_counseled" class="form-control text-uppercase" style="width: 15rem;" required>
                                            <option value="Yes" {{ $treatment->counseled == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ $treatment->counseled == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="">
                                    <span class="text-secondary">Referred: </span>
                                        <select name="e_referred" class="form-control text-uppercase" style="width: 15rem;" required>
                                            <option value="Yes" {{ $treatment->referred == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ $treatment->referred == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class=""><span class="text-secondary">Next Visit:</span><input name="e_nextvisit" required type="date" value="{{ $treatment->next_date_visit }}" class="form-control text-uppercase"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="container d-flex justify-content-center">
                <button class="btn form-control w-25 text-light" type="submit" style="background-color: #FF6684;">Save</button>
            </div>
        </form>
    @endif
<script src="{{ url('assets/edit.js') }}"></script>	
@endsection