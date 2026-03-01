@extends("parent_layout")
@section("big_title","المساعدات")
@section("small_title","المستفيدين من المساعدات")
@section("page_content")
@section("css")
{{--
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
@endsection
<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">نوع المساعدة</th>
            <th scope="col">اسم المستفيد</th>
            <th scope="col">رقم هوية المستفيد</th>
            <th scope="col">حالة المساعدة</th>
            <th scope="col">ملاحظات</th>
            <th scope="col">تاريخ استلام المساعدة</th>
            <th scope="col">مكان استلام المساعدة</th>
            <th scope="col">العمليات</th>

        </tr>
    </thead>
    @foreach ($aidBeneficiaries as $aid_beneficiary)
    <tbody>
        <tr>
            <th scope="row">{{$aid_beneficiary->id }}</th>
            <td>{{ $aid_beneficiary->aid->aid_type }}</td>
            <td>{{ $aid_beneficiary->beneficiary->name }}</td>
            <td>{{ $aid_beneficiary->beneficiary->national_number }}</td>
            <td>{{ $aid_beneficiary->aid_status }}</td>
            <td>{{ $aid_beneficiary->rejection_reason }}</td>
            <td>{{ $aid_beneficiary->received_date }}</td>
            <td>{{ $aid_beneficiary->delivery_location }}</td>
            @if ($aid_beneficiary->aid_status == 'غير مستلم')
            <td>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"
                    data-id="{{ $aid_beneficiary->id }}" >
                    اعتماد
                </button>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectionModel"
                    data-id="{{ $aid_beneficiary->id }}" >
                    رفض
                </button>
            </td>
            @elseif ($aid_beneficiary->aid_status == 'مرفوض')
            <td>
                <button type="button" class="btn btn-danger" disabled>
                   مرفوض
                </button>
            </td>
            @elseif ($aid_beneficiary->aid_status == 'مستلم')
            <td>
                <button type="button" class="btn btn-success" disabled>
                    تم استلام المساعدة
                </button>
            </td>
            @endif


        </tr>
    </tbody>
    @endforeach
</table>
{{-- {{ $aids->links('pagination::bootstrap-5') }} --}}
<!-- aproval model-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route("approval") }}" method="POST" id="approvalForm">
                @csrf
                    <input type="hidden" name="beneficiary_id" id="beneficiary_id">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إدخال البيانات</h5>
                    <button type="button" class="btn-danger" data-bs-dismiss="modal" aria-label="إغلاق">اغلاق</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="delivery_location" class="form-label">مكان استلام المساعدة</label>
                        <input type="text" class="form-control" id="delivery_location" name="delivery_location" required>
                    </div>

                    <!-- يمكنك إضافة المزيد من الحقول هنا -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary" style="margin-right: 8px">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- rejection model-->
<div class="modal fade" id="rejectionModel" tabindex="-1" aria-labelledby="rejectionModelLabel" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route("rejection") }}" method="POST" id="rejectionForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="rejectionModelLabel">إدخال البيانات</h5>
                    <button type="button" class="btn-danger" data-bs-dismiss="modal" aria-label="إغلاق">اغلاق</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">سبب الرفض</label>
                        <input type="text" class="form-control" id="rejection_reason" name="rejection_reason" required>
                        <input type="hidden" class="form-control" name="beneficiary_id_rejection" id="beneficiary_id_rejection">

                    </div>

                    <!-- يمكنك إضافة المزيد من الحقول هنا -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary" style="margin-right: 8px">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section("js")
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const approvalModal = document.getElementById('exampleModal');

approvalModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    // استخرج البيانات من الزر المضغوط
    const id = button.getAttribute('data-id');
    // const name = button.getAttribute('data-name');

    // ضعها داخل الفورم
    document.getElementById('beneficiary_id').value = id;
    // document.getElementById('name').value = name;
});

</script>
{{-- //rejectionModel --}}
<script>
    const rejectionModal = document.getElementById('rejectionModel');

    rejectionModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    // استخرج البيانات من الزر المضغوط
    const id = button.getAttribute('data-id');

    // ضعها داخل الفورم
    document.getElementById('beneficiary_id_rejection').value = id;
});

</script>


@endsection
