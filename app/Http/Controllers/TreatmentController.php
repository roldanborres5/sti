<?php

namespace App\Http\Controllers;

use App\Models\treatment;
use App\Models\patient_tb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class TreatmentController extends Controller
{
    public function store( Request $request){
        $today = now()->startOfDay();
        $enteredDate = $request->input('datevisit');
        $transactionDate = Carbon::parse($enteredDate)->startOfDay();
        if ($transactionDate > $today) {
            return back()->with('error','Error! Date is ahead of the current date!');
        }
        $treatexist = DB::table('treatment_tb')
            ->where('client_treatment_no', $request->input('hidden_clientno'))
            ->whereDate('date_visit', $request->input('datevisit'))
            ->exists();
        if($treatexist){
            return back()->with('error','Error! Patient date visit already existed!');
        }
        else{
            $conditions = $request->input('typesti', []); 
            $conditions = array_filter($conditions, function($value) { return !is_null($value) && $value !== ''; });
            $typeofsti = implode(', ', $conditions);
            $treatment = treatment::create([
                'client_treatment_no' => $request->input('hidden_clientno'),
                'date_visit' => $request->input('datevisit'),
                'type_visit' => $request->input('typevisit'),
                'diagnosis' => $request->input('diagnosis'),
                'type_sti' => $typeofsti,
                'cervical' => $request->input('cervical'),
                'urethral' => $request->input('urethral'),
                'viganal' => $request->input('viganal'),
                'wet' => $request->input('wet'),
                'rpr' => $request->input('rpr'),
                'tpha' => $request->input('tpha'),
                'treated' => $request->input('treated'),
                'counseled' => $request->input('counseled'),
                'referred' => $request->input('referred'),
                'next_date_visit' => $request->input('next_date_visit'),
                'syphilis' => $request->input('syphilis'),
                'hiv' => $request->input('hiv'),
                'hepatitis' => $request->input('hepatitis'),
                'slide_number' => $request->input('slide_number')
            ]);
        }
        $patient_code = $treatment->client_treatment_no; 
        if(!$treatment){
            return back()->with('error','Error! Patient Insert Error!');
        }
        return back()->with('success','Treatment Inserted Successfully!');
    }

    public function viewTreatment($treatment_id){
        $treatment = treatment::find($treatment_id);
        $exist = explode(', ', $treatment->type_sti);
        if (!$treatment) {
            return redirect()->back()->with('error', 'Treatment not found.');
        }
        return view('edit-treatment', compact('treatment','exist'));
    }

    public function editTreatment(Request $request){
        $conditions = $request->input('e_typesti', []); 
        $conditions = array_filter($conditions, function($value) { return !is_null($value) && $value !== ''; });
        $typeofsti = implode(', ', $conditions);
        $treatment_id = $request->input('treatment_id');
        $treatment = treatment::where('treatment_id', $treatment_id)->first();
        $treatment->date_visit = $request->input('e_date');
        $treatment->type_visit = $request->input('e_typevisit');
        $treatment->diagnosis = $request->input('e_diagnosis');
        $treatment->type_sti = $typeofsti;
        $treatment->cervical = $request->input('e_cervical');
        $treatment->urethral = $request->input('e_urethral');
        $treatment->viganal = $request->input('e_viganal');
        $treatment->wet = $request->input('e_wets');
        $treatment->tpha = $request->input('e_tpha');
        $treatment->treated = $request->input('e_treated');
        $treatment->counseled = $request->input('e_counseled');
        $treatment->referred = $request->input('e_referred');
        $treatment->rpr = $request->input('e_rpr');
        $treatment->syphilis = $request->input('e_syphilis');
        $treatment->hiv = $request->input('e_hiv');
        $treatment->hepatitis = $request->input('e_hepatitis');
        $treatment->next_date_visit = $request->input('e_nextvisit');
        $treatment->slide_number = $request->input('e_slide_number');
        $treatment->save();

        if (!$treatment) {
            return redirect()->back()->with('error', 'Edit Treatment Error!');
        }
        return redirect()->route('edit-treatment', ['treatment_id' => $treatment->treatment_id])->with('success', 'Treatement updated successfully!');
    }
    public function redirectTreatment($client_treatment_no){
        DD($client_treatment_no);
        $patient = patient_tb::where('client_no', $client_treatment_no)->first();
        $patreat = treatment::join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
            ->where('treatment_tb.client_treatment_no', $client_treatment_no)
            ->select('treatment_tb.*')
            ->get();
        if ($patient) {
            return view('patient-view', compact('patient', 'patreat'));
        } else {
            return view('patient-view')->with('error', 'No patient found.');
        }
    }

}
