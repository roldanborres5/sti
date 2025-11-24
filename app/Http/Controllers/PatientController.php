<?php

namespace App\Http\Controllers;

use App\Models\patient_tb;
use App\Models\treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class PatientController extends Controller
{
    public function latest()
    {
        $lastClient = patient_tb::orderBy('patient_id', 'desc')->first();
        $lastclino = $lastClient ? $lastClient->client_no + 1 : 1;
        return view('/patient',compact('lastclino'));
    }
    // check dates
    public function validateDates($dates, $format = 'Y-m-d') {
        $errors = [];
        $currentDate = new \DateTime();
        $currentYear = $currentDate->format('Y');
        $maxAgeDate = (clone $currentDate)->modify('-100 years');
    
        foreach ($dates as $key => $date) {
            $d = \DateTime::createFromFormat($format, $date);
            if (!$d || $d->format($format) !== $date) {
                $fieldName = $this->getFieldName($key);
                $errors[$key] = "The $fieldName is not valid or does not match the format YYYY-MM-DD.";
            } elseif ($key === 'birthdate') {
                if ($d < $maxAgeDate) {
                    $errors[$key] = "The Birthdate cannot be more than 100 years old.";
                } elseif ($d > $currentDate) {
                    $errors[$key] = "The Birthdate cannot be in the future.";
                } elseif ($d->format('Y') === $currentYear) {
                    $errors[$key] = "The Birthdate cannot be within the current year.";
                }
            } elseif ($key === 'date_reg') {
                if ($d->format('Y') !== $currentYear) {
                    $errors[$key] = "The Date Register must be within the current year.";
                }
            }
        }
        return $errors;
    }
    
    
    private function getFieldName($key) {
        switch ($key) {
            case 'date_reg':
                return 'Date Register';
            case 'birthdate':
                return 'Birthdate';
            case 'appointment_date':
                return 'Appointment Date';
            default:
                return $key;
        }
    }
    // Store Patient
    public function store(Request $request){
        $dates = [
            'date_reg' => $request->input('date_reg'),
            'birthdate' => $request->input('birthdate'),
        ];
        $errors = $this->validateDates($dates);
        if (!empty($errors)) {
            // Handle errors
            foreach ($errors as $field => $error) {
                return redirect()->back()->withErrors($errors)->withInput();
            }
        }
        $patientReg = patient_tb::create([
            'client_no' => $request->input('clientno'),
            'client_grp' => $request->input('clientgroup'),
            'place_origin' => $request->input('placeorigin'),
            'date_reg' => $request->input('date_reg'),
            'surname' => $request->input('surname'),
            'firstname' => $request->input('firstname'),
            'initial' => $request->input('minitial'),
            'suffix' => $request->input('ext'),
            'birthdate' => $request->input('birthdate'),
            'age' => Carbon::parse($request->birthdate)->age,
            'gender' => $request->input('gender'),
            'civilstats' => $request->input('civilstatus'),
            'municipality' => $request->input('municipality'),
            'city' => $request->input('city'),
            'barangay' => $request->input('barangay'),
            'street' => $request->input('street'),
            'occupation' => $request->input('occupation'),
            'contact_num' => $request->input('contact'),
            'establishment' => $request->input('establishment'),
            'add_establishment' => $request->input('add_establishment'),
            'screen_name' => $request->input('screen_name'),
            'user_id' => Auth::id()
        ]);
        $latestpat = $patientReg->client_no;
        if (!$patientReg) {
            return back()->with('error', 'Error! Patient Insert Error!');
        }
        return redirect('/patient-view/' . $latestpat)->with('success', 'Patient Inserted Successfully!');
    }
    public function patshow($latestpat){
        $patient = patient_tb::where('client_no', $latestpat)->first();
        $patreat = treatment::join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
            ->where('treatment_tb.client_treatment_no', $latestpat)
            ->select('treatment_tb.*')
            ->get();
        if ($patient) {
            return view('patient-view', compact('patient', 'patreat'))->with('success', 'Patient Inserted Successfully!');
        } else {
            return view('patient-view')->with('error', 'No patient found.');
        }
    }
    // Record Page
    public function search(Request $request){
        $clientnum = $request->input('client_no');
        $firstname = $request->input('firstname');
        $surname = $request->input('surname');
        $query = patient_tb::query();
        if(!empty($clientnum)){
            $query->where('client_no', '=', $clientnum);
        }
        if(!empty($firstname)){
            $query->where('firstname', 'LIKE', '%' . $firstname . '%');
        }
        if(!empty($surname)){
            $query->where('surname', 'LIKE', '%' . $surname . '%');
        }
        
        $below15 = patient_tb::where('age', '<', 15)->get();

        $result = $query->get();
        return view('record',[
            'result' => $result,
            'clientnum' => $clientnum ?? '', 
            'firstname' => $firstname ?? '', 
            'surname' => $surname ?? '',
            'below15' => $below15
        ]);
    }
    
    public function editPerson(Request $request, $client_no) {
        $cli_no = $request->input('pat_id');
        $pat = patient_tb::where('patient_id', $cli_no)->first();
        $pat->client_no = $request->input("e_clientno");
        $pat->client_grp = $request->input("e_clientgroup");
        $pat->surname = $request->input("e_surname");
        $pat->firstname = $request->input("e_firstname");
        $pat->initial = $request->input("e_midname");
        $pat->suffix = $request->input("e_suffix");
        $pat->birthdate = $request->input("e_bday");
        $pat->age = $request->input("e_age");
        $pat->gender = $request->input("e_gender");
        $pat->civilstats = $request->input("e_civilstatus");
        $pat->barangay = $request->input("e_address");
        $pat->street = " ";
        $pat->city = " ";
        $pat->municipality = " "; 
        $pat->establishment = $request->input("e_establishment");
        $pat->add_establishment = $request->input("e_add_establishment");
        $pat->screen_name = $request->input("e_screen_name");
        $pat->occupation = $request->input("e_occupation");
        $pat->contact_num = $request->input("e_contact");
        $pat->user_id = Auth::id();
        $pat->save();
        return redirect()->route('edit.patient', ['client_no' => $pat->client_no])->with('success', 'Patient updated successfully!');
    }
}