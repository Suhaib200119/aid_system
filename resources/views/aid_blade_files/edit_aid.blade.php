@extends("parent_layout")
@section("big_title","تعديل مساعدات")
@section("small_title","تعديل نوع مساعدات")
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
<form action="{{ route('aid.update',$aid->id) }}" method="POST">
    @csrf
@method('PUT')
    <div class="form-group">
        <label for="aid_type">نوع المساعدات الجديد</label>
        <input type="text" name="aid_type" class="form-control" id="aid_type" placeholder="إدخل نوع المساعدات الجديد" value="{{ old('aid_type', $aid->aid_type) }}">
    </div>

    <div class="form-group">
        <label for="aid_description">وصف المساعدة</label>
        <input type="text" name="aid_description" class="form-control" id="aid_description" placeholder="إدخل وصف المساعدة الجديد" value="{{ old('aid_description', $aid->description) }}">
    </div>

    <button type="submit" class="btn btn-primary">تعديل</button>

</form>
<br>
    @if (Session('success'))
        <div class="alert alert-success">
            {{ Session('success') }}
        </div>
    @endif

@endsection
