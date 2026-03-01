<?php

namespace App\Http\Controllers;

use App\Models\aid;
use Illuminate\Http\Request;

class AidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aids = aid::paginate(5);
        return view("aid_blade_files.index", [
           "aids"=>$aids
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("aid_blade_files.add_aid");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'aid_type' => 'required|string|max:255',
                'aid_description' => 'nullable|string|max:1000',
        ],
        [
            'aid_type.required' => 'نوع المساعدة مطلوب',
            'aid_type.string' => 'نوع المساعدة يجب أن يكون نصاً',
            'aid_type.max' => 'نوع المساعدة لا يمكن أن يتجاوز 255 حرفاً',
            'aid_description.string' => 'وصف المساعدة يجب أن يكون نصاً',
            'aid_description.max' => 'وصف المساعدة لا يمكن أن يتجاوز 1000 حرفاً',

        ]);
        aid::create(
            [
                "aid_type"=>$request->aid_type,
                "description"=>$request->aid_description,
            ]
        );
       return redirect()->back()->with("success","تم إضافة المساعدة بنجاح");
    }

    /**
     * Display the specified resource.
     */
    public function show(aid $aid)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(aid $aid)
    {
        return view("aid_blade_files.edit_aid", [
            "aid" => $aid
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, aid $aid)
    {
         $request->validate(
            [
                'aid_type' => 'required|string|max:255',
                'aid_description' => 'nullable|string|max:1000',
        ],
        [
            'aid_type.required' => 'نوع المساعدة مطلوب',
            'aid_type.string' => 'نوع المساعدة يجب أن يكون نصاً',
            'aid_type.max' => 'نوع المساعدة لا يمكن أن يتجاوز 255 حرفاً',
            'aid_description.string' => 'وصف المساعدة يجب أن يكون نصاً',
            'aid_description.max' => 'وصف المساعدة لا يمكن أن يتجاوز 1000 حرفاً',

        ]);
        $aid->update(
            [
                "aid_type"=>$request->aid_type,
                "description"=>$request->aid_description,
            ]
        );
       return redirect()->back()->with("success","تم تعديل المساعدة بنجاح");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(aid $aid)
    {
        aid::destroy($aid->id);
        return redirect()->back()->with("success","تم حذف المساعدة بنجاح");
    }
}
