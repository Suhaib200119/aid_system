@extends('parent_layout')
@section('big_title', 'عرض المساعدات')
@section('small_title', 'عرض المساعدات المًضافة')
@section('page_content')
    @if ($aids)
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">نوع المساعدة</th>
                    <th scope="col">وصف المساعدة</th>
                    <th scope="col">العمليات</th>
                </tr>
            </thead>
            @foreach ($aids as $aid)
                <tbody>
                    <tr>
                        <th scope="row">{{$aid->id }}</th>
                        <td>{{ $aid->aid_type }}</td>
                        <td>{{ $aid->description }}</td>
                        <td>
                            <a href="{{ route('aid.edit', $aid->id) }}" class="btn btn-danger">تعديل</a>
                            <form action="{{ route('aid.destroy', $aid->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-primary">حذف</button>
                            </form>
                            <a href="{{ route('beneficiaries_of_aid', $aid->id) }}" class="btn btn-success">المستفيدين من المساعدة</a>
                        </td>

                    </tr>
                </tbody>
            @endforeach
        </table>
        {{ $aids->links('pagination::bootstrap-5') }}
    @else
        <h3>لا يوجد مساعدات لعرضها لعرضها</h3>
    @endif

    @if (Session('success'))
        <div class="alert alert-success">
            {{ Session('success') }}
        </div>
    @elseif (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
@endsection
