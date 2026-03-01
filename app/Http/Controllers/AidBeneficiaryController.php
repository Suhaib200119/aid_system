<?php

namespace App\Http\Controllers;

use App\Models\Aid_Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

class AidBeneficiaryController extends Controller
{




    /**
     * Store a newly created resource in storage.
     */
    public function assigned_aid(Request $request)
    {
        $ids = $request->beneficiary_ids;
        $aid_id = $request->aid_id;
        $counter = 0;
        if (is_array($ids) && count($ids) > 0) {
            foreach ($ids as $id) {
                $aidBeneficiary = new Aid_Beneficiary();
                $aidBeneficiary->aid_id = $aid_id;
                $aidBeneficiary->beneficiary_id = $id;
                $aidBeneficiary->rejection_reason = "المستفيد غير مستلم المساعدة";
                $aidBeneficiary->received_date = null;
                $aidBeneficiary->delivery_location = null;
                $status = $aidBeneficiary->save();
                if ($status) {
                    $counter++;
                }
            }
            if ($counter == count($ids)) {
                return redirect()->back()->with('success', 'تم تسجيل المساعدات للمستفيدين بنجاح');
            } else {
                return redirect()->back()->with('error', 'فشل في تسجيل المساعدات للمستفيدين');
            }
        } else {
            return redirect()->back()->with('error', 'لا يوجد مستفيدين محددين لتسجيل المساعدات لهم');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $aidBeneficiaries = Aid_Beneficiary::where('aid_id', $id)->get();
        if ($aidBeneficiaries->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد مستفيدين لهذه المساعدة');
        } else {
            return view('aid_blade_files.Beneficiaries_of_aid')->with('aidBeneficiaries', $aidBeneficiaries);
        }
    }


    public function approval(Request $request)
    {
        $aidBeneficiary = Aid_Beneficiary::find($request->get("beneficiary_id"));
        $aidBeneficiary->aid_status = "مستلم";
        $aidBeneficiary->delivery_location = $request->get("delivery_location");
        $aidBeneficiary->received_date = Date::now();
        $aidBeneficiary->rejection_reason = null;
        if ($aidBeneficiary->save()) {
            return redirect()->back()->with('success', 'تم اعتماد تسليم المساعدة بنجاح');
        } else {
            return redirect()->back()->with('error', "حدثت مشكلة يرجى المحاولة لاحقًا");
        }
    }


    public function rejection(Request $request)
    {
        $aidBeneficiary = Aid_Beneficiary::find($request->get("beneficiary_id_rejection"));
        $aidBeneficiary->aid_status = "مرفوض";
        $aidBeneficiary->rejection_reason = $request->get("rejection_reason");
        if ($aidBeneficiary->save()) {
            return redirect()->back()->with('success', 'تم رفض المساعدة بنجاح');
        } else {
            return redirect()->back()->with('error', "حدثت مشكلة يرجى المحاولة لاحقًا");
        }
    }
}
