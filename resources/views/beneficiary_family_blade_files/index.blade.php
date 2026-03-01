@extends('parent_layout_beneficiary')
@section('content')
<div class="container">
    <h2>بيانات الأسرة</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>الرقم الوطني</th>
                <th>صلة القرابة</th>
                <th>تاريخ الميلاد</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->national_number }}</td>
                <td>{{ $member->relationship }}</td>
                <td>{{ $member->date_of_birth }}</td>
            </tr>
            @endforeach
        </tbody>
    </table
@endsection
