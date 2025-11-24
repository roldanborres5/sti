<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\patient_tb;
use App\Models\treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard(){
        $unverified = User::WHERE('status',0)->get();
        $count = $unverified->count();
        $month = now()->format('F');
        $today = Carbon::today();

        if(Auth::user()->status === 1 || Auth::user()->status === 2){

            $today_diagnos = treatment::select(
                treatment::raw('COUNT(CASE WHEN type_sti = "Normal" THEN 1 ELSE NULL END) as normal'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Gonorrhea" THEN 1 ELSE NULL END) as gonorrhea'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Bacterial Vaginosis" THEN 1 ELSE NULL END) as bacterial_vaginosis'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Genital Warts" THEN 1 ELSE NULL END) as genital_warts'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Trichomoniasis" THEN 1 ELSE NULL END) as trichomoniasis'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Vaginal Candidiasis" THEN 1 ELSE NULL END) as vaginal_candidiasis'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Non Gonococcal Infection" THEN 1 ELSE NULL END) as non_gonococcal'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Genital Herpes" THEN 1 ELSE NULL END) as genital_herpes'),
                treatment::raw('COUNT(CASE WHEN type_sti = "Syphilis" THEN 1 ELSE NULL END) as yphilis'),
                treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Other%" THEN 1 ELSE NULL END) as others') 
            )
            ->join('patient_tb', 'treatment_tb.client_treatment_no', '=', 'patient_tb.client_no')
            ->whereDate('date_visit', Carbon::today())
            ->get();

            $today_clientgrp = patient_tb::select(
                DB::raw('COUNT(CASE WHEN gender = "Male" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as male'),
                DB::raw('COUNT(CASE WHEN gender = "Female" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as female'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "RFSW" THEN 1 ELSE NULL END) as rfsw'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "FLSW" THEN 1 ELSE NULL END) as flsw'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "MSW" THEN 1 ELSE NULL END) as msw'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "MSM" THEN 1 ELSE NULL END) as msm'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "CLSW" THEN 1 ELSE NULL END) as clsw'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "TG" THEN 1 ELSE NULL END) as tg'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "Referral" THEN 1 ELSE NULL END) as referral'),
                patient_tb::raw('COUNT(CASE WHEN client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as outpatient')
            )
            ->join('treatment_tb', 'treatment_tb.client_treatment_no', '=', 'patient_tb.client_no')
            ->whereDate('date_visit', Carbon::today())
            ->get();

            $outpat = DB::table('treatment_tb')
            ->join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
            ->select(
                DB::raw('COUNT(CASE WHEN type_sti = "Normal" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_normal'),
                DB::raw('COUNT(CASE WHEN type_sti = "Gonorrhea" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_gonorrhea'),
                DB::raw('COUNT(CASE WHEN type_sti = "Bacterial Vaginosis" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_vaginosis'),
                DB::raw('COUNT(CASE WHEN type_sti = "Genital Warts" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_warts'),
                DB::raw('COUNT(CASE WHEN type_sti = "Trichomoniasis" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_tri'),
                DB::raw('COUNT(CASE WHEN type_sti = "Vaginal Candidiasis" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_candidiasis'),
                DB::raw('COUNT(CASE WHEN type_sti = "Non Gonococcal Infection" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_non'),
                DB::raw('COUNT(CASE WHEN type_sti = "Genital Herpes" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_herpes'),
                DB::raw('COUNT(CASE WHEN type_sti = "Syphilis" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_syphilis'),
                DB::raw('COUNT(CASE WHEN type_sti = "Other" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_other')
            )
            ->whereDate('date_visit', Carbon::today())
            ->get();

            $clienttoday = patient_tb::whereDate('date_reg',$today)->orderBy('client_no', 'asc')->get();
            $treattoday = DB::table('treatment_tb')
            ->join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
            ->whereDate('treatment_tb.date_visit', $today)
            ->select('patient_tb.client_no as client_no','patient_tb.surname','patient_tb.firstname','patient_tb.gender')
            ->orderBy('client_no', 'asc')->get();

            $today_count = DB::table('patient_tb')->select(DB::raw('COUNT(*) as today_count')) ->whereDate('date_reg', Carbon::today()) ->first() ->today_count;
            $diagnosis_today = DB::table('treatment_tb')->select(DB::raw('COUNT(*) as diag_count')) ->whereDate('date_visit', Carbon::today()) ->first() ->diag_count;
            
            $patient = treatment::join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
                ->select('treatment_tb.*','patient_tb.*')
                ->whereBetween('treatment_tb.next_date_visit', [Carbon::now()->subWeek(), Carbon::now()])
                ->get();
            return view('/dashboard',compact('count','unverified','patient','today_count','today_diagnos','today_clientgrp','diagnosis_today','outpat','clienttoday','treattoday'));
        }
        else{
            Auth::logout();
            return redirect('/login')->with('error','Your account is not activated. Contact Admin!');
        }
    }
    public function verifyUser($id){
        $user = User::find($id);
        if ($user) {
            $user->status = 2;
            $user->save();
            return redirect()->back()->with('success', 'User verified successfully.');
        }
        return redirect()->back()->with('error', 'User not found.');
    }
    public function groupsearch(Request $request){
        $clientgroup = $request->input('clientgroup') ?? 'RFSW';
        $typesti = $request->input('typesti') ?? 'Normal';

        $view = treatment::join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
            ->select('client_treatment_no','treatment_tb.*','patient_tb.*')
            ->where('client_grp', $clientgroup)
            ->where('type_sti',$typesti)
            ->whereBetween('date_visit', [Carbon::now()->subWeek(), Carbon::now()])
            ->get();
        return view('group',['view' => $view]);

    }
}