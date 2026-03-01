<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary_family;
use Illuminate\Http\Request;

class BeneficiaryFamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Beneficiary_family::where('beneficiary_id', auth()->guard("beneficiary")->user()->id)->get();
        return view("beneficiary_family_blade_files.index", compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("beneficiary_family_blade_files.add_member_family");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            "national_number" => "required|size:9",
            'relationship' => 'required',
            'date_of_birth' => 'required|date',

        ], [
            'name.required' => 'يجب عليك إدخال اسم الفرد الذي تريد إضافته',
            "national_number.required" => "يجب عليك إدخال الرقم الوطني",
            "national_number.size" => "يجب أن يكون الرقم الوطني مكونًا من 9 أرقام",
            'relationship.required' => 'يجب عليك إدخال صلة القرابة',
            'date_of_birth.required' => 'يجب عليك إدخال تاريخ الميلاد',

        ]);


        $member = new Beneficiary_family();
        $member->name = $request->name;
        $member->national_number = $request->national_number;
        $member->relationship = $request->relationship;
        $member->date_of_birth = $request->date_of_birth;
        $member->beneficiary_id = auth()->guard("beneficiary")->user()->id;
        $status = $member->save();
        if ($status) {
            return redirect()->back()->with("success", "تم إضافة عضو جديد بنجاح");
        } else {
            return redirect()->back()->with("error", "حدث خطأ أثناء إضافة عضو جديد");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Beneficiary_family $beneficiary_family)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Beneficiary_family $beneficiary_family)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beneficiary_family $beneficiary_family)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Beneficiary_family $beneficiary_family)
    {
        //
    }
}
