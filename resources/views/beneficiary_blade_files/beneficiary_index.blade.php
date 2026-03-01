@extends('parent_layout')
@section('big_title', 'المتسفيدين')
@section('small_title', 'عرض المستفيدين')
@section('page_content')
@if ($beneficiaries->count() > 0)
<form action="{{ route('get_beneficiary_by_filter') }}" method="post">
    @csrf

    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="filter_search_label">فلتر البحث</label>
            <select class="form-control" id="filterSearch" name="filterSearch" onchange="search_value_type()">
                <option value="name">الأسم</option>
                <option value="national_number">رقم الهوية</option>
                <option value="address">المدينة</option>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="user_input_label" id="user_input_label">الأسم</label>
            <input type="text" class="form-control" name="user_input" id="user_input" placeholder="أدخل الأسم">
        </div>
    </div>
    <button type="submit" class="btn btn-primary">بحث</button>
</form>
<br>
<table class="table">
    <thead>
        <tr>
            <th scope="col">تحديد</th>
            <th scope="col">#</th>
            <th scope="col">صورة الهوية</th>
            <th scope="col">اسم المستفيد</th>
            <th scope="col">رقم الهوية</th>
            <th scope="col">رقم الجوال</th>
            <th scope="col">المدينة</th>
            <th scope="col">المنطقة</th>
            <th scope="col">تاريخ الميلاد</th>
            <th scope="col">حالة الحساب</th>
            <th scope="col">العمليات</th>
        </tr>
    </thead>
    <form action="{{ route('assigned_aid') }}" method="post" id="assigned_aid_form">
        @csrf
    </form>

    @foreach ($beneficiaries as $beneficiary)
    <tbody>
        <tr>
            <td>
                @if ($beneficiary->status == 'active')
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="gridCheck" name="beneficiary_ids[]"
                        value="{{ $beneficiary->id }}" form="assigned_aid_form">
                </div>
                @endif
            </td>
            <th scope="row">{{ $beneficiary->id }}</th>
            <td><img src="{{ asset($beneficiary->id_photo) }}" alt="{{ $beneficiary->name }} image" width="50px"
                    height="50px"></td>
            <td>{{ $beneficiary->name }}</td>
            <td>{{ $beneficiary->national_number }}</td>
            <td>{{ $beneficiary->phone }}</td>
            <td>{{ $beneficiary->address }}</td>
            <td>{{ $beneficiary->area->area_name }}</td>
            <td>{{ $beneficiary->date_of_birth }}</td>
            <td>{{ $beneficiary->status }}</td>
            <td>
                @if ($beneficiary->status == 'inactive')
                <a href="{{ route('beneficiary_accept_request', $beneficiary->id) }}" class="btn btn-primary">قبول
                    الطلب</a>
                @endif
                @if ($beneficiary->status == 'active')
                <a href="{{ route('show_beneficiary_family', $beneficiary->id) }}" class="btn btn-warning">عرض بيانات
                    العائلة</a>
                @endif
            </td>

        </tr>
    </tbody>
    @endforeach
</table>
<div class="d-flex align-items-end gap-2">
        <label for="aid_type">اختر نوع المساعدة التي تريد تسجيلها للمستفيدين المحددين : </label>
        <select class="form-control" id="aid_id" name="aid_id" form="assigned_aid_form" style="width: 30%;margin-left: 20px">
            @foreach ($aids as $aid )
            <option value="{{ $aid->id }}">{{ $aid->aid_type }}</option>
            @endforeach
        </select>
            <input type="submit" class="btn btn-success" value="تسجيل مساعدة" form="assigned_aid_form" style="height: auto">

    </div>


@else
<center>
    <h3 class="btn-primary">لا يوجد مستفيدين لعرضهم</h3>
</center>
@endif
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
@section('js')
<script>
    function search_value_type() {
            const filter = document.getElementById('filterSearch').value;

            const userInputLabel = document.getElementById('user_input_label');
            const userInput = document.getElementById('user_input');
            if(filter === 'name') {
                userInputLabel.textContent = 'الأسم';
                userInput.placeholder = 'أدخل الأسم';
            }else if (filter === 'national_number') {
                userInputLabel.textContent = 'رقم الهوية';
                userInput.placeholder = 'أدخل رقم الهوية';
            } else if (filter === 'address') {
                userInputLabel.textContent = 'المدينة';
                userInput.placeholder = 'أدخل اسم المدينة';
            }


        }
</script>

@endsection
