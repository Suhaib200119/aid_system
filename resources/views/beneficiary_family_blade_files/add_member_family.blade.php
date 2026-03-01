@extends('parent_layout_beneficiary')
@section('content')
<h1>إضافة عضو جديد للأسرة</h1>
     @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error )
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    <form
     action="{{ route('store_member') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">الأسم كاملاً</label>
            <input type="text" class="form-control" name="name" id="name" aria-describedby="name"
                placeholder="أدخل الأسم كاملاً">
        </div>
        <div class="form-group">
            <label for="national_number">رقم الهوية</label>
            <input type="text" class="form-control" name="national_number" id="national_number"
                placeholder="أدخل رقم الهوية">
        </div>
        <div class="form-group">
            <label for="date_of_birth">تاريخ الميلاد</label>
            <input type="date" class="form-control" name="date_of_birth" id="date_of_birth"
                placeholder="أدخل تاريخ الميلاد">
        </div>
        <div class="form-group">
            <label for="relationship">صلة القرابة</label>
            <select class="form-control" id="relationship" name="relationship">
                <option value="ابن">ابن</option>
                <option value="ابنة">ابنة</option>
                <option value="زوجة">زوجة</option>
                <option value="أب">أب</option>
                <option value="أم">أم</option>
                <option value="أخرى">أخرى</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">إضافة</button>
    </form>
<br>
@if (Session('success'))
<div class="alert alert-success">
    {{ Session('success') }}
</div>
@endif
@endsection
