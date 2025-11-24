@extends('layouts.app')
<title>{{ config('', 'Patient Register') }}</title>

@section('content')
<body>
	<div class="main container rounded-2">
		<form action="{{ route('patientRegister') }}" method="POST">
			@csrf
			<div class="container pat" style="background-color: #FFF0F5 !important;">
				@if ($errors->any())
					<div class="alert alert-danger text-center">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				<table class="table table-borderless">
					<tbody>
						<tr>
							<h3 class="mt-4 p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Patient Registration</h3>
							<td><span class="text-danger">*</span> <span class="text-secondary">Client No:</span><input type="text" name="clientno" class="form-control" value="{{ $lastclino }}" required></td>
							<td>
								<span class="text-danger">*</span>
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
							</td>
						</tr>
						<tr>
							<td><span class="text-danger">*</span> <span class="text-secondary">Place of Origin:</span><input type="text" name="placeorigin" class="form-control" value="{{ old('placeorigin') }}"></td>
							<td><span class="text-danger">*</span> <span class="text-secondary">Date:</span><input type="date" name="date_reg" class="form-control" value="{{ old('date_reg') }}"></td>
						</tr>
					</tbody>
				</table>
				<table class="table table-borderless">
					<tbody>
						<tr>
							<h3 class="p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Patient Information</h3>
							<td>
								<div class=""><span class="text-danger">*</span> <span class="text-secondary">Surname:</span><input type="text" name="surname" class="form-control" value="{{ old('surname') }}" required></div>
								<div class="mt-3 "><span class="text-danger">*</span> <span class="text-secondary">Firstname:</span><input type="text" name="firstname" class="form-control" value="{{ old('firstname') }}" required></div>
								<div class="mt-3 "><span class="text-secondary">Middlename:</span><input type="text" name="minitial" class="form-control" value="{{ old('minitial') }}"></div>
								<div class="mt-3 "><span class="text-secondary">Extension:</span><input type="text" name="ext" class="form-control" value="{{ old('ext') }}"></div>
							</td>
							<td class="w-50">
								<div class="d-flex">
									<div class="ms-5">
										<span class="text-danger">*</span> <span class="text-secondary">Birthdate:</span><input type="date" id="birthdate" name="birthdate" class="form-control" style="width: 38vh;" value="{{ old('birthdate') }}" required>
									</div>
									<div class="ms-3">
										<span class="text-danger">*</span> <span class="text-secondary">Age:</span><input type="text" id="age" name="age" value="" class="form-control w-50" disabled>
									</div>
								</div>
								<div class="d-flex mt-4 ms-5">
									<span class="text-danger">*</span>
									<span class="text-secondary me-3">Gender:</span>
									<div>
										<div class="form-check">
											<input class="form-check-input border-dark" type="radio" name="gender" value="Male" required>
											<label class="form-check-label">
												Male
											</label>
										</div>
										<div class="form-check">
											<input class="form-check-input border-dark" type="radio" name="gender" value="Female" required>
											<label class="form-check-label">
												Female
											</label>
										</div>
									</div>
								</div>
								<div class="ms-5 mt-3">
									<span class="text-danger">*</span>
									<span class="text-secondary">CivilStatus:</span>
									<select name="civilstatus" class="form-control w-50" required>
										<option value="" selected disabled> -STATUS-</option>
										<option value="Single" {{ old('civilstatus') == 'Single' ? 'selected' : '' }}>Single</option>
										<option value="Married" {{ old('civilstatus') == 'Married' ? 'selected' : '' }}>Married</option>
										<option value="Widow/er" {{ old('civilstatus') == 'Widow/er' ? 'selected' : '' }}>Widow/er</option>
										<option value="Legally Separated/ Divorced" {{ old('civilstatus') == 'Legally Separated/ Divorced' ? 'selected' : '' }}>Legally Separated/ Divorced</option>
									</select>
								</div>
							</td>
							<td></td>
						</tr>
						<tr>
							<td>
								<hr>
							</td>
							<td>
								<hr>
							</td>
						</tr>
						<td>
							<h3 class="p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Establishment Information</h3>
						</td>
						<tr>
							<td>
								<div class=""><span class="text-secondary">Establishment:</span><input type="text" name="establishment" class="form-control" value="{{ old('establishment') }}" required></div>
								<div class="mt-3 "><span class="text-secondary">Address of Establishment:</span><input type="text" name="add_establishment" class="form-control" value="{{ old('add_establishment') }}" required></div>
							</td>
							<td>
								<div class=""><span class="text-secondary">Screen Name:</span><input type="text" name="screen_name" class="form-control" value="{{ old('screen_name') }}" required></div>
							</td>
						</tr>
						<td>
							<hr>
						</td>
						<td>
							<hr>
						</td>
					</tbody>
					<tbody>
						<tr>
							<td>
								<h3 class="p-2 rounded fw-bolder text-light" style="background-color: #FF6684;">Patient Address</h3>
							</td>
						</tr>
						<tr>
							<td><span class="text-secondary">Municipality:</span><input type="text" name="municipality" class="form-control" value="{{ old('municipality') }}"></td>
							<td><span class="text-danger">*</span> <span class="text-secondary">City:</span><input type="text" name="city" class="form-control" value="{{ old('city') }}" required></td>
						</tr>
						<tr>
							<td><span class="text-danger">*</span> <span class="text-secondary">Barangay:</span><input type="text" name="barangay" class="form-control" value="{{ old('barangay') }}" required></td>
							<td><span class="text-secondary">Street:</span><input type="text" name="street" class="form-control" value="{{ old('street') }}"></td>
						</tr>
						<tr>
							<td><span class="text-danger">*</span> <span class="text-secondary">Occupation:</span><input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}" required></td>
							<td><span class="text-secondary">Contact Number:</span><input type="number" id="numberInput" maxlength="11" pattern="\id{11}" name="contact" class="form-control" value="{{ old('contact') }}"></td>
						</tr>
						<tr>
							<td>
								<button class="btn form-control w-50 text-center fw-bolder fs-5 submit text-light" style="background-color: #FF6684;" type="submit">
									SUBMIT
								</button>
							</td>
							<td></td>
						</tr>
					</tbody>
				</table>
			</div>
		</form>
	</div>
	<script src="{{ url('assets/script.js') }}"></script>	
</body>
@endsection
