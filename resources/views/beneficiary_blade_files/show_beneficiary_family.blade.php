@extends('parent_layout')
@section('big_title', 'المستفيدين')
@section('small_title', 'عرض بيانات الأسرة للمستفيد')
@section('page_content')
    <div class="container">
        <h2>
            بيانات الأسرة للمستفيد: {{ $beneficiary_name }}
        </h2>
        <table class="table">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الرقم الوطني</th>
                    <th>صلة القرابة</th>
                    <th>تاريخ الميلاد</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($members as $member)
                    <tr>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->national_number }}</td>
                        <td>{{ $member->relationship }}</td>
                        <td>{{ $member->date_of_birth }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- <div class="text-center">
            <a href="{{ route('export_data', $member->id) }}" class="btn btn-primary">تصدير البيانات إلى Excel</a>
        </div> --}}
    </div>
@endsection
