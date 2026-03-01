@extends("parent_layout_beneficiary")
@section("title", "الصفحة الرئيسية للمستفيد")
@section("content")
@if ($aids->isEmpty())
<h1>لا يوجد مساعدات</h1>
@else
    <h1>المساعدات الخاصة بك وحالتها</h1>
 <div class="container">
    <table class="table">
            <thead>
                <tr>
                    <th>نوع المساعدة</th>
                    <th>حالة المساعدة</th>
                    <th>ملاحظات</th>
                    <th>وقت الاستلام</th>
                    <th>مكان الاستلام</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $aids as $item)
                <tr>
                        <td>{{ $item->aid->aid_type }}</td>
                       <td>{{ $item->aid_status }}</td>
                        <td>{{ $item->rejection_reason }}</td>
                         <td>{{ $item->received_date }}</td>
                          <td>{{ $item->delivery_location }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
 </div>
@endif
@endsection
