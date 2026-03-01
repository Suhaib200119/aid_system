<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\aid;
use App\Models\area;
use App\Models\beneficiary;
use App\Models\Beneficiary_family;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthController extends Controller
{

    public function showCreateForm()
    {
        return view("User_Auth_Blade_Files.create_account_page");
    }

    public function craete(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|string",
        ], [
            "name.required" => "الاسم مطلوب",
            "email.required" => "البريد الإلكتروني مطلوب",
            "email.email" => "يجب عليك إدخال بريد إلكتروني صحيح",
            "email.unique" => "هذا البريد الإلكتروني مسجل بالفعل",
            "password.required" => "يجب عليك إدخال كلمة المرور",

        ]);

        $user = User::create([
            "name" => $request->get("name"),
            "email" => $request->get("email"),
            "password" => bcrypt($request->get("password")),
            "type" => $request->get("type"),
        ]);
        if ($user) {
            return redirect()->route('showLoginForm')->with('success', "تم إنشاء الحساب بنجاح، يمكنك الآن تسجيل الدخول");
        } else {
            return back()->withErrors(['error' => "فشلت عملية تسجيل الدخول"]);
        }
    }

    public function showLoginForm()
    {
        return view("User_Auth_Blade_Files.login_page");
    }


    public function login(Request $request)
    {
        $request->validate([

            "email" => "required|email",
            "password" => "required"
        ], [
            "email.required" => "البريد الإلكتروني مطلوب",
            "email.email" => "يجيب عليك إدخال بريد إلكتروني صحيح",
            "password.required" => "يجب عليك إدخال كلمة المرور",
        ]);
        $email = $request->get("email");
        $password = $request->get("password");

        if (auth()->guard('web')->attempt(['email' => $email, 'password' => $password])) {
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
        } else {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }
    }



    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        return redirect()->route('showLoginForm')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}
