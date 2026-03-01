@extends("parent_layout")
@section("big_title","تعديل منطقة")
@section("small_title","تعديل بيانات منطقة موجودة")
@section("page_content")
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error )
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<form action="{{ route('areas.update',$area->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="area_name">اسم المنطقة</label>
        <input type="text" name="area_name" class="form-control" id="area_name" placeholder="إدخل اسم المنطقة" value="{{ old('area_name', $area->area_name) }}">
    </div>

    <div class="form-group">
        <label for="area_code">كود المنطقة</label>
        <input type="text" name="area_code" class="form-control" id="area_code" placeholder="إدخل كود المنطقة" value="{{ old ('area_code',$area->area_code) }}">
        <small id="AreaCodeHelp" class="form-text text-muted">يجب ان يبدأ كود المنطقة ب # ويجب ان يتكون من 4
            ارقام</small>
    </div>

    <div class="form-group">
        <label for="area_description">وصف المنطقة</label>
        <input type="text" name="area_description" class="form-control" id="area_description" placeholder="إدخل وصف المنطقة" value="{{ old('area_description', $area->description) }}">
    </div>
    <div class="form-group">
        <label for="exampleFormControlSelect2">اختر مسئول المنطقة</label>
        <select name="employee_id" class="form-control" id="exampleFormControlSelect2" >
            @foreach ( $employee as $emp )
            <option value="{{ $emp->id }}">
                {{ $emp->name }}
            </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">تعديل</button>

</form>



@endsection
