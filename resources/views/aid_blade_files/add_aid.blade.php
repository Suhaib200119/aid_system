@extends("parent_layout")
@section("big_title","إضافة مساعدات")
@section("small_title","إضافة نوع مساعدات جديد")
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
<form action="{{ route('aid.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="aid_type">نوع المساعدة</label>
        <input type="text" name="aid_type" class="form-control" id="aid_type" placeholder="إدخل نوع المساعدة">
    </div>

    <div class="form-group">
        <label for="aid_description">وصف المساعدة</label>
        <input type="text" name="aid_description" class="form-control" id="aid_description" placeholder="إدخل وصف المساعدة">
    </div>

    <button type="submit" class="btn btn-primary">حفظ</button>

</form>
<br>
    @if (Session('success'))
        <div class="alert alert-success">
            {{ Session('success') }}
        </div>
    @elseif (Session('error'))
        <div class="alert alert-danger">
            {{ Session('error') }}
        </div>
    @endif

@endsection
