<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Carbon\Carbon;
use App\Models\patient_tb;
use App\Models\treatment;
use App\Models\tally;
use App\Models\reactive;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Item;

class ReportController extends Controller
{
    public function show(Request $request){
        $currentDate = Carbon::now();
        Carbon::setWeekStartsAt(Carbon::SUNDAY);
        Carbon::setWeekEndsAt(Carbon::SATURDAY);
        $startOfWeek = $currentDate->copy()->startOfWeek();
        $endOfWeek = $currentDate->copy()->endOfWeek();


        $searchMonth = $request->input('searchdate') ?? $currentDate->startOfMonth()->format('Y-m-d');
        $searchMonth1 = $request->input('searchdate1') ?? $currentDate->endOfMonth()->format('Y-m-d');
        $formattedDate = Carbon::createFromFormat('Y-m-d', $searchMonth)->format('F j, Y');
        $formattedDate1 = Carbon::createFromFormat('Y-m-d', $searchMonth1)->format('F j, Y');

        $searchWeek = $request->input('searchdate') ?? $startOfWeek->format('Y-m-d');
        $searchWeek1 = $request->input('searchdate1') ?? $endOfWeek->format('Y-m-d');
        $formattedDate2 = Carbon::createFromFormat('Y-m-d', $searchWeek)->format('F j, Y');
        $formattedDate3 = Carbon::createFromFormat('Y-m-d', $searchWeek1)->format('F j, Y');

        $gender = patient_tb::select(
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND age < 15 THEN 1 ELSE NULL END) as male_under15'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND age < 15 THEN 1 ELSE NULL END) as female_under15'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND age BETWEEN 15 AND 17 THEN 1 ELSE NULL END) as male_15a17'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND age BETWEEN 15 AND 17 THEN 1 ELSE NULL END) as female_15a17'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND age BETWEEN 18 AND 24 THEN 1 ELSE NULL END) as male_18a24'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND age BETWEEN 18 AND 24 THEN 1 ELSE NULL END) as female_18a24'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND age BETWEEN 25 AND 34 THEN 1 ELSE NULL END) as male_25a34'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND age BETWEEN 25 AND 34 THEN 1 ELSE NULL END) as female_25a34'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND age BETWEEN 35 AND 44 THEN 1 ELSE NULL END) as male_35a44'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND age BETWEEN 35 AND 44 THEN 1 ELSE NULL END) as female_35a44'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND age >= 45 THEN 1 ELSE NULL END) as male_great45'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND age >= 45 THEN 1 ELSE NULL END) as female_great45'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" THEN 1 ELSE NULL END) as total_male'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" THEN 1 ELSE NULL END) as total_female'),
        )
        ->join('treatment_tb', 'treatment_tb.client_treatment_no', '=', 'patient_tb.client_no')
        ->whereBetween('date_visit', [$searchMonth, $searchMonth1])
        ->get();

        $reg_count = patient_tb::select(
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" THEN 1 ELSE NULL END) as reg_male'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" THEN 1 ELSE NULL END) as reg_female')
        )
        ->whereBetween('date_reg', [$searchMonth, $searchMonth1])
        ->get();
        

        $setGender = ['Gender'];
        $maleUnder15 = [];
        $femaleUnder15 = [];
        $male15a17 = [];
        $female15a17 = [];
        $male18a24 = [];
        $female18a24 = [];
        $male25a34 = [];
        $female25a34 = [];
        $male35a44 = [];
        $female35a44 = [];
        $maleGreat45 = [];
        $femaleGreat45 = [];
        
        foreach ($gender as $data) {
            $maleUnder15[] =  $data->male_under15;
            $femaleUnder15[] = $data->female_under15;
            $male15a17[] =  $data->male_15a17;
            $female15a17[] = $data->female_15a17;
            $male18a24[] =  $data->male_18a24;
            $female18a24[] = $data->female_18a24;
            $male25a34[] =  $data->male_25a34;
            $female25a34[] = $data->female_25a34;
            $male35a44[] =  $data->male_35a44;
            $female35a44[] = $data->female_35a44;
            $maleGreat45[] =  $data->male_great45;
            $femaleGreat45[] = $data->female_great45;
            $totalmale =  $data->total_male;
            $totalfemale = $data->total_female;
        }
        
        $selectedMonth = Carbon::createFromFormat('Y-m-d', $searchMonth)->format('Y/m/d');

        $chart = (new LarapexChart)->settype('bar')
            ->setTitle('Age Groups by Gender Month of ' . $selectedMonth)
            ->setXAxis($setGender)
            ->setDataLabels(true)
            ->setDataset([
                [
                    'name' => 'Male Under 15',
                    'data' => $maleUnder15
                ],
                [
                    'name' => 'Female Under 15',
                    'data' => $femaleUnder15
                ],
                [
                    'name' => 'Male 15-17',
                    'data' => $male15a17
                ],
                [
                    'name' => 'Female 15-17',
                    'data' => $female15a17
                ],
                [
                    'name' => 'Male 18-24',
                    'data' => $male18a24
                ],
                [
                    'name' => 'Female 18-24',
                    'data' => $female18a24
                ],
                [
                    'name' => 'Male 25-34',
                    'data' => $male25a34
                ],
                [
                    'name' => 'Female 25-34',
                    'data' => $female25a34
                ],
                [
                    'name' => 'Male 35-44',
                    'data' => $male35a44
                ],
                [
                    'name' => 'Female 35-44',
                    'data' => $female35a44
                ],
                [
                    'name' => 'Male Greater 45',
                    'data' => $maleGreat45
                ],
                [
                    'name' => 'Female Greater 45',
                    'data' => $femaleGreat45
                ],
        ]);

        $piechart = (new LarapexChart)->pieChart()
        ->setTitle('Age Groups by Gender ' . $selectedMonth)
        ->addData([$totalmale, $totalfemale])
        ->setDataLabels(true)
        ->setLabels(['Male', 'Female']);

        // Query Tallies
        $tally = DB::table('tally_tb')
            ->select(
                'category','tally_date',
                DB::raw('SUM(CASE WHEN type = "MSM" THEN tally ELSE 0 END) as MSM'),
                DB::raw('SUM(CASE WHEN type = "TGW" THEN tally ELSE 0 END) as TGW'),
                DB::raw('SUM(CASE WHEN type = "M" THEN tally ELSE 0 END) as M'),
                DB::raw('SUM(CASE WHEN type = "F" THEN tally ELSE 0 END) as F'),
                DB::raw('SUM(CASE WHEN type = "FSW" THEN tally ELSE 0 END) as FSW'),
                DB::raw('SUM(CASE WHEN type = "PREG" THEN tally ELSE 0 END) as PREG'))
            ->where(DB::raw("DATE_FORMAT(tally_date, '%Y-%m')"), [$searchMonth])
            ->groupBy('tally_date','category')
            ->orderBy('tally_date', 'desc')
            ->get();

        // Query Reactive
        $reactive = reactive::orderBy('reactive_date', 'desc')
        ->where(DB::raw("DATE_FORMAT(reactive_date, '%Y-%m')"), [$searchMonth])
        ->get();
        // Type of STI
        $today_diagnos = treatment::select(
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Normal%" THEN 1 ELSE NULL END) as normal'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Gonorrhea%" THEN 1 ELSE NULL END) as gonorrhea'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Bacterial Vaginosis%" THEN 1 ELSE NULL END) as bacterial_vaginosis'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Genital Warts%" THEN 1 ELSE NULL END) as genital_warts'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Trichomoniasis%" THEN 1 ELSE NULL END) as trichomoniasis'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Vaginal Candidiasis%" THEN 1 ELSE NULL END) as vaginal_candidiasis'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Non Gonococcal Infection%" THEN 1 ELSE NULL END) as non_gonococcal'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Genital Herpes%" THEN 1 ELSE NULL END) as genital_herpes'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Syphilis%" THEN 1 ELSE NULL END) as yphilis'),
            treatment::raw('COUNT(CASE WHEN type_sti LIKE "%Other%" THEN 1 ELSE NULL END) as others') 
        )
        ->join('patient_tb', 'treatment_tb.client_treatment_no', '=', 'patient_tb.client_no')
        ->whereBetween('date_visit', [$searchMonth, $searchMonth1])
        ->get();

        $today_clientgrp = patient_tb::select(
            patient_tb::raw('COUNT(CASE WHEN gender = "Male" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as male'),
            patient_tb::raw('COUNT(CASE WHEN gender = "Female" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as female'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "RFSW" THEN 1 ELSE NULL END) as rfsw'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "FLSW" THEN 1 ELSE NULL END) as flsw'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "MSW" THEN 1 ELSE NULL END) as msw'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "MSM" THEN 1 ELSE NULL END) as msm'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "CLSW" THEN 1 ELSE NULL END) as clsw'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "TG" THEN 1 ELSE NULL END) as tg'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "Referral" THEN 1 ELSE NULL END) as referral'),
            patient_tb::raw('COUNT(CASE WHEN client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as outpatient'),
        )
        ->join('treatment_tb', 'treatment_tb.client_treatment_no', '=', 'patient_tb.client_no')
        ->whereBetween('date_visit', [$searchMonth, $searchMonth1])
        ->get();

        // Outpatient Query and Charts
        $outpat = DB::table('treatment_tb')
        ->join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
        ->select(
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Normal%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_normal'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Gonorrhea%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_gonorrhea'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Bacterial Vaginosis%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_vaginosis'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Genital Warts%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_warts'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Trichomoniasis%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_tri'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Vaginal Candidiasis%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_candidiasis'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Non Gonococcal Infection%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_non'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Genital Herpes%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_herpes'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Syphilis%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_syphilis'),
            DB::raw('COUNT(CASE WHEN type_sti LIKE "%Other%" AND client_grp = "Outpatient/ Walk in" THEN 1 ELSE NULL END) as out_other')
        )
        ->whereBetween('date_visit', [$searchMonth, $searchMonth1])
        ->get();
        
        $out_normal = [];
        $out_gonorrhea = [];
        $out_vaginosis = [];
        $out_warts = [];
        $out_tri = [];
        $out_candidiasis = [];
        $out_non = [];
        $out_herpes = [];
        $out_syphilis = [];
        $out_other = [];
        
        foreach ($outpat as $data) {
            $out_normal[] =  $data->out_normal;
            $out_gonorrhea[] = $data->out_gonorrhea;
            $out_vaginosis[] =  $data->out_vaginosis;
            $out_warts[] = $data->out_warts;
            $out_tri[] = $data->out_tri;
            $out_candidiasis[] =  $data->out_candidiasis;
            $out_non[] = $data->out_non;
            $out_herpes[] =  $data->out_herpes;
            $out_syphilis[] = $data->out_syphilis;
            $out_other[] =  $data->out_other;
        }
        
        $selectedMonth = Carbon::createFromFormat('Y-m-d', $searchMonth)->format('Y/m/d');

        $chart1 = (new LarapexChart)->settype('bar')
            ->setTitle('Age Groups by Gender Month of ' . $selectedMonth)
            ->setXAxis($setGender)
            ->setDataLabels(true)
            ->setDataset([
                [
                    'name' => 'Normal',
                    'data' => $out_normal
                ],
                [
                    'name' => 'Gonorrhea',
                    'data' => $out_gonorrhea
                ],
                [
                    'name' => 'Bacterial Vaginosis',
                    'data' => $out_vaginosis
                ],
                [
                    'name' => 'Genital Warts',
                    'data' => $out_warts
                ],
                [
                    'name' => 'Trichomoniasis',
                    'data' => $out_tri
                ],
                [
                    'name' => 'Vaginal Candidiasis',
                    'data' => $out_candidiasis
                ],
                [
                    'name' => 'Non Gonococcal Infection',
                    'data' => $out_non
                ],
                [
                    'name' => 'Genital Herpes',
                    'data' => $out_herpes
                ],
                [
                    'name' => 'Syphilis',
                    'data' => $out_syphilis
                ],
                [
                    'name' => 'Other',
                    'data' => $out_other
                ]
        ]);


        // Client STI Query
        $clientsti = DB::table('patient_tb')
        ->join('treatment_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
        ->select('type_sti', 'client_grp',
            DB::raw("COUNT(CASE WHEN gender = 'Male' THEN 1 END) as male_count"),
            DB::raw("COUNT(CASE WHEN gender = 'Female' THEN 1 END) as female_count")
        )
        ->whereBetween('date_visit', [$searchMonth, $searchMonth1])
        ->groupBy('type_sti', 'client_grp')
        ->orderBy('client_grp')
        ->get();

        // Check Establishment
        $estabCount = DB::table('patient_tb')
        ->select('establishment', DB::raw('count(*) as estab_count'))
        ->groupBy('establishment')
        ->get();

        // names
        $clienttoday = patient_tb::whereBetween('date_reg',[$searchWeek, $searchWeek1])->orderBy('client_no', 'asc')->get();
        $treattoday = DB::table('treatment_tb')
        ->join('patient_tb', 'patient_tb.client_no', '=', 'treatment_tb.client_treatment_no')
        ->whereBetween('treatment_tb.date_visit', [$searchWeek, $searchWeek1])
        ->select('patient_tb.client_no as client_no','patient_tb.surname','patient_tb.firstname','patient_tb.gender','treatment_tb.slide_number')
        ->orderBy('slide_number', 'asc')->get();

        return view('/report', [
            'gender' => $gender,
            'chart' => $chart,
            'piechart' => $piechart,
            'tally' => $tally,
            'reactive' => $reactive,
            'searchdate' => $formattedDate,
            'searchdate1' => $formattedDate1,
            'searchdate2' => $formattedDate2,
            'searchdate3' => $formattedDate3,
            'today_diagnos' => $today_diagnos,
            'today_clientgrp' => $today_clientgrp,
            'outpat'=> $outpat,
            'estabCount'=> $estabCount,
            'clientsti'=> $clientsti,
            'chart1' => $chart1,
            'reg_count' => $reg_count,
            'clienttoday' => $clienttoday,
            'treattoday' => $treattoday
        ]);
    }

    public function viewPatient(Request $request){
        $establishment = $request->input('establishment');
        $patient = DB::table('patient_Tb')
        ->where('establishment', $establishment)
        ->get();
        return response()->json(['patient' => $patient]);
    }

    public function insertTally(Request $request) {
        $count = $request->input('count');
        for($i = 0; $i < $count; $i++) {
            $tallyData = tally::create([
                'tally_date' => $request->input('input2_' . $i),
                'category' => $request->input('input_' . $i),
                'type' => $request->input('input3_' . $i),
                'tally' => $request->input('input4_' . $i)
            ]);
            if (!$tallyData) {
                return back()->with('error', 'Error! Tally Insert Error!');
            }
        }
        return redirect('/report')->with('success', 'Tally Inserted Successfully!');
    }

    public function insertReactive(Request $request) {
        $count = $request->input('count2');
        for($i = 0; $i < $count; $i++) {
            $reactive = reactive::create([
                'reactive_date' => $request->input('reactiveDate_' . $i),
                'reactive' => $request->input('reactive_' . $i),
                'age' => $request->input('reactiveAge_' . $i),
                'gender' => $request->input('reactiveGender_' . $i),
                'address' => $request->input('reactiveAddress_' . $i),
                'remarks' => $request->input('reactiveRemarks_' . $i),
                'react_type' => $request->input('reactiveType_' . $i)
            ]);
    
            if (!$reactive) {
                return back()->with('error', 'Error! Reactive Insert Error!');
            }
        }
        return redirect('/report')->with('success', 'Reactive Inserted Successfully!');
    }

    // Export Tallies
    public function exportTallyToCSV(Request $request) {
        $searchMonth = $request->input('searchdate') ?? Carbon::now()->format('Y-m');
        $filename = "tally_and_reactives.csv";
    
        $tallies = DB::table('tally_tb')
            ->select(
                'tally_date', 'category', 
                DB::raw('SUM(CASE WHEN type = "MSM" THEN tally ELSE 0 END) as MSM'),
                DB::raw('SUM(CASE WHEN type = "TGW" THEN tally ELSE 0 END) as TGW'),
                DB::raw('SUM(CASE WHEN type = "M" THEN tally ELSE 0 END) as M'),
                DB::raw('SUM(CASE WHEN type = "F" THEN tally ELSE 0 END) as F'),
                DB::raw('SUM(CASE WHEN type = "FSW" THEN tally ELSE 0 END) as FSW'),
                DB::raw('SUM(CASE WHEN type = "PREG" THEN tally ELSE 0 END) as PREG')
            )
            ->where(DB::raw("DATE_FORMAT(tally_date, '%Y-%m')"), $searchMonth)
            ->groupBy('tally_date', 'category')
            ->get();
    
        $reactive = Reactive::orderBy('reactive_date', 'desc')->get();
    
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
    
        $columns = ['Tally Date', 'Category', 'MSM', 'TGW', 'M', 'F', 'FSW', 'PREG'];
    
        $callback = function() use ($tallies, $columns, $reactive) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
    
            // Write tallies data
            foreach ($tallies as $tally) {
                fputcsv($file, [
                    $tally->tally_date,
                    $tally->category,
                    $tally->MSM,
                    $tally->TGW,
                    $tally->M,
                    $tally->F,
                    $tally->FSW,
                    $tally->PREG
                ]);
            }
    
            // Add a separator for clarity
            fputcsv($file, []);
            fputcsv($file, ['react_date','reactive','age','gender','address','remarks']);
    
            // Write reactive data
            foreach ($reactive as $react) {
                fputcsv($file, [
                    $react->reactive_date,
                    $react->reactive,
                    $react->age,
                    $react->gender,
                    $react->address,
                    $react->remarks
                ]);
            }
    
            fclose($file);
        };
    
        return response()->stream($callback, 200, $headers);
    }
}