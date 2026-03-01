<?php

namespace App\Http\Controllers;

use App\Models\aid;
use App\Models\Aid_Beneficiary;
use App\Models\beneficiary;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class BeneficiaryController extends Controller
{

    public function getAllAids()
    {
        $all_aids = aid::all();
        return $all_aids;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beneficiaries = beneficiary::all();
        return view("beneficiary_blade_files.beneficiary_index", [
            "beneficiaries" => $beneficiaries,
            "index_type" => "all",
            "aids" => $this->getAllAids(),
        ]);
    }
    public function beneficairy_active()
    {
        $beneficiaries = beneficiary::where("status", "active")->get();
        return view("beneficiary_blade_files.beneficiary_index", [
            "beneficiaries" => $beneficiaries,
            "index_type" => "active_only",
            "aids" => $this->getAllAids(),
        ]);
    }
    public function beneficairy_inactive()
    {
        $beneficiaries = beneficiary::where("status", "inactive")->get();
        return view("beneficiary_blade_files.beneficiary_index", [
            "beneficiaries" => $beneficiaries,
            "index_type" => "inactive_only",
            "aids" => $this->getAllAids(),

        ]);
    }

    // get the beneficiary by filter
    public function get_beneficiary_by_filter(Request $request)
    {
        $filter = $request->input("filterSearch");
        $user_input = $request->input("user_input");

        if ($filter == "national_number") {
            $beneficiaries = beneficiary::where("national_number", $user_input)->get();
        } elseif ($filter == "address") {
            $beneficiaries = beneficiary::where("address", $user_input)->get();
        } elseif ($filter == "name") {
            $beneficiaries = beneficiary::where("name", "like", "%" . $user_input . "%")->get();
        } else {
            $beneficiaries = beneficiary::all();
        }
        return view("beneficiary_blade_files.beneficiary_index", [
            "beneficiaries" => $beneficiaries,
            "index_type" => "bySearch",

        ]);
    }
    public function accept_request(beneficiary $beneficiary)
    {
        $beneficiary->status = "active";
        $beneficiary->save();
        return redirect()->back()->with("success", "تم قبول طلب المستفيد بنجاح");
    }



    /**
     * Display the specified resource.
     */
    public function show(beneficiary $beneficiary)
    {
        $members = $beneficiary->familyMembers()->get();
        return view("beneficiary_blade_files.show_beneficiary_family", [
            "beneficiary_name" => $beneficiary->name,
            "members" => $members
        ]);
    }

    public function export_data(beneficiary $beneficiary)
    {
        $members = $beneficiary->familyMembers()->get();
        return (new FastExcel($members))->download('beneficiary_family_members.xlsx', function ($member) {
            return [
                'Name' => $member->name,
                'Age' => $member->age,
                'Relation' => $member->relation
            ];
        });
    }


    public function getHomePage()
    {
        $auth_id = auth()->guard("beneficiary")->id();
        $aids = Aid_Beneficiary::where("beneficiary_id", $auth_id)->get();
        return view("beneficiary_blade_files.home_page",[
                "aids"=>$aids
        ]);
    }
}
