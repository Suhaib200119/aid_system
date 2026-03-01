<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\area;
use App\Models\beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeneficiaryAuthController extends Controller
{
    public function createAccount()
    {
        $areas = area::all();
        return view("Beneficicary_Auth_Blade_Files.create_account_beneficiary", [
            "areas" => $areas
        ]);
    }



    public function storeAccount(Request $request)
    {
        $request->validate([

            "name" => "required|string",
            "national_number" => "required|size:9",
            "phone" => "required|size:10",
            "address" => "required|string",
            "date_of_birth" => "required|date",
            "id_photo" => "required",
            "area_id" => "required",
            "password" => "required|string",
        ], [
            "name.required" => "الرجاء إدخال الاسم",
            "national_number.required" => "الرجاء إدخال الرقم الوطني",
            "national_number.size" => "الرجاء إدخال رقم وطني مكون من 9 أرقام",
            "phone.required" => "الرجاء إدخال رقم الهاتف",
            "phone.size" => "الرجاء إدخال رقم هاتف مكون من 10 أرقام",
            "address.required" => "الرجاء إدخال العنوان",
            "date_of_birth.required" => "الرجاء إدخال تاريخ الميلاد",
            "id_photo.required" => "الرجاء تحميل صورة الهوية",
            "area_id.required" => "الرجاء اختيار المنطقة",
            "password.required" => "الرجاء إدخال كلمة المرور",

        ]);


        $beneficiary = new beneficiary();
        $beneficiary->name = $request->name;
        $beneficiary->national_number = $request->national_number;
        $beneficiary->phone = $request->phone;
        $beneficiary->address = $request->address;
        $beneficiary->date_of_birth = $request->date_of_birth;

        if ($request->hasFile('id_photo')) {
            $fileName = time() . '.' . $request->id_photo->extension();
            $request->id_photo->move(public_path('uploads/beneficiaries'), $fileName);
            $beneficiary->id_photo = 'uploads/beneficiaries/' . $fileName;
        }

        $beneficiary->area_id = $request->area_id;
        $beneficiary->password = bcrypt($request->password);
        $status = $beneficiary->save();
        if ($status) {
            return redirect()->back()->with("success", "تم إنشاء الحساب بنجاح انتظر تفعيل الحساب حتى تتمكن من تسجيل الدخول");
        } else {
            return redirect()->back()->with("error", "حدث خطأ أثناء إنشاء الحساب");
        }
    }

    public function showLoginForm()
    {
        return view("Beneficicary_Auth_Blade_Files.beneficiary_login");
    }

    public function login(Request $request)
    {
        $request->validate([
            "national_number" => "required|size:9",
            "password" => "required|string",
        ], [
            "national_number.required" => "الرجاء إدخال الرقم الوطني",
            "national_number.size" => "الرجاء إدخال رقم وطني مكون من 9 أرقام",
            "password.required" => "الرجاء إدخال كلمة المرور",
        ]);

        $credentials = $request->only('national_number', 'password');

        if (auth()->guard('beneficiary')->attempt($credentials)) {
            $user = auth()->guard('beneficiary')->user();
            if ($user->status == "active") {
                return redirect()->route("home_page");
            } else {
                return back()->with('error', "حسابك غير مفعل، يرجى التواصل مع الدعم الفني لتفعيل الحساب");
            }
        } else {
            return redirect()->back()->with('error', 'الرقم الوطني أو كلمة المرور غير صحيحة');
        }
    }

    public function logout_beneficiary()
    {
        Auth::guard("beneficiary")->logout();
        return redirect()->route('showLoginFormBeneficiary')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}
