@extends('parent_layout')
@section('big_title', 'عرض المناطق')
@section('small_title', 'عرض المناطق المضافة')
@section('page_content')
    @if (Session('success'))
        <div class="alert alert-success">
            {{ Session('success') }}
        </div>
    @elseif (Session('error'))
        <div class="alert alert-danger">
            {{ Session('error') }}
        </div>
    @endif
    <hr>
    @if ($areas)
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">اسم المنطقة</th>
                    <th scope="col">كود المنطقة</th>
                    <th scope="col">وصف المنطقة</th>
                    <th scope="col">مسئول المنطقة</th>
                    <th scope="col">العمليات</th>
                </tr>
            </thead>
            @foreach ($areas as $area)
                <tbody>
                    <tr>
                        <th scope="row">{{ $area->id }}</th>
                        <td>{{ $area->area_name }}</td>
                        <td>{{ $area->area_code }}</td>
                        <td>{{ $area->description }}</td>
                        <td>
                            {{ $area->employee->name }}

                        <td>
                            <a href="{{ route('areas.edit', $area->id) }}" class="btn btn-danger">تعديل</a>
                            <form action="{{ route('areas.destroy', $area->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-primary">حذف</button>
                        </td>

                    </tr>
                </tbody>
            @endforeach
        </table>
        {{ $areas->links('pagination::bootstrap-5') }}
    @else
        <h3>لا يوجد مناطق لعرضها</h3>
    @endif
@endsection
