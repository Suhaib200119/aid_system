<?php

namespace App\Http\Controllers;

use App\Models\aid;
use Illuminate\Http\Request;
use App\Models\area;
use App\Models\beneficiary;
use App\Models\Beneficiary_family;

class StatisticController extends Controller
{
     public function statistic_page(){
            $beneficiary_active_count = beneficiary::where('status', 'active')->count();
            $beneficiary_inactive_count = beneficiary::where('status', 'inactive')->count();
            $beneficiary_family_count = Beneficiary_family::count();
            $areas_count = area::count();
            $aids_count = aid::count();
            return view('statistic_page')->with([
                'beneficiary_active_count' => $beneficiary_active_count,
                "beneficiary_inactive_count"=>$beneficiary_inactive_count,
                "beneficiary_family_count"=>$beneficiary_family_count,
                "areas_count"=>$areas_count,
                "aids_count"=>$aids_count
            ]);

    }
}
