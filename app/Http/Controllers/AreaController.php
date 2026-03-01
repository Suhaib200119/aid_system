<?php

namespace App\Http\Controllers;

use App\Models\area;
use App\Models\User;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_areas = area::paginate(3);
        return view("area_blade_files.index",[
            "areas"=>$all_areas
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employee = User::where("type", "employee")->get();
        return view("area_blade_files.add_area",
        ["employee"=>$employee]
    );
    // ->with("employee", $employee);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "area_name"=>"required|string|unique:areas,area_name",
            "area_code"=>"required|string|unique:areas,area_code|size:5|starts_with:#",
            "area_description"=>"nullable|string",
        ],
        [
            "area_name.required"=>"يجب عليك إدخال اسم المنطقة",
            "area_name.unique"=>"يجب عليك إدخال اسم منطقة غير موجود في عمود اسم المناطق",

            "area_code.required"=>"يجب عليك إدخال كود المنطقة",
            "area_code.unique"=>"يجب عليك إدخال كود منطقة غير موجود في عمود كود المنطقة",
            "area_code.size"=>"يجب ان يكون كود المنطقة مكون من 5 ارقام",
            "area.starts_with"=>"يجب ان يبدأ كود المنطق ب #"



        ]
        );

            area::create([
                "area_name"=>$request->get("area_name"),
                "area_code"=>$request->get("area_code"),
                "description"=>$request->get("area_description"),
                "employee_id"=>$request->get("employee_id"),
            ]);

            return redirect()->route("areas.index")->with("success", "تم إضافة المنطقة بنجاح");
    }

    /**
     * Display the specified resource.
     */
    public function show(area $area)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(area $area)
    {
        $employee = User::where("type", "employee")->get();
    return view("area_blade_files.edit_area")->with([
        "area"=>$area,
        "employee"=>$employee
    ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, area $area)
    {
        $request->validate([
            "area_name"=>"required|string|unique:areas,area_name,".$area->id,
            "area_code"=>"required|string|unique:areas,area_code,".$area->id."|size:5|starts_with:#",
            "area_description"=>"nullable|string",
        ],
        [
            "area_name.required"=>"يجب عليك إدخال اسم المنطقة",
            "area_name.unique"=>"يجب عليك إدخال اسم منطقة غير موجود في عمود اسم المناطق",

            "area_code.required"=>"يجب عليك إدخال كود المنطقة",
            "area_code.unique"=>"يجب عليك إدخال كود منطقة غير موجود في عمود كود المنطقة",
            "area_code.size"=>"يجب ان يكون كود المنطقة مكون من 5 ارقام",
            "area.starts_with"=>"يجب ان يبدأ كود المنطق ب #"
        ]
        );

        $area->update([
            "area_name"=>$request->get("area_name"),
            "area_code"=>$request->get("area_code"),
            "description"=>$request->get("area_description"),
            "employee_id"=>$request->get("employee_id"),
        ]);

        return redirect()->route("areas.index")->with("success", "تم تعديل المنطقة بنجاح");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(area $area)
    {
        $result = area::destroy($area->id);
        if ($result) {
            return redirect()->route("areas.index")->with("success", "تم حذف المنطقة بنجاح");
        } else {
            return redirect()->route("areas.index")->with("error", "حدث خطأ أثناء حذف المنطقة");
        }
    }
}
