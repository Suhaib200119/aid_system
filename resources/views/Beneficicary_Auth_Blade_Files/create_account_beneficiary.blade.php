<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>صفحة إنشاء حساب للمستفيدين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <div style="width: 400px; margin: 100px auto;">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error )
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="alert alert-primary" role="alert" style="text-align: center;width: 100%;">
            أهلا وسهلا بكم في صفحة تسجيل بيانات المستفيدين
        </div>
        <form action="{{ route("store_account_beneficiaery") }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="name">الأسم كاملاً</label>
                <input type="text" name="name" class="form-control" id="name">
            </div>

            <div class="form-group">
                <label for="national_number">رقم الهوية</label>
                <input type="text" name="national_number" class="form-control" id="national_number "
                    aria-describedby="national_number">
            </div>
            <div class="form-group">
                <label for="phone">رقم الجوال</label>
                <input type="text" name="phone" class="form-control" id="phone" aria-describedby="phone">
            </div>
            <div class="form-group">
                <label for="address">المحافظة</label>
                <input type="text" name="address" class="form-control" id="address" aria-describedby="address">
            </div>
            <div class="form-group">
                <label for="date_of_birth">تاريخ الميلاد</label>
                <input type="date" name="date_of_birth" class="form-control" id="date_of_birth"
                    aria-describedby="date_of_birth">
            </div>
            <div class="form-group">
                <label for="id_photo">صورة الهوية</label>
                <input type="file" name="id_photo" class="form-control" id="id_photo" aria-describedby="id_photo">
            </div>
            <div class="form-group">
                <label for="area_id">المنطقة</label>
                <select class="form-control" id="area" name="area_id">
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}">{{ $area->area_name }} : {{ $area->area_code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">كلمة المرور</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
            </div>
            <br>
            <button type="submit" class="btn btn-primary">إنشاء الحساب</button>
        </form>
        <br>
        @if(session("success"))
        <div class="alert alert-success" role="alert" style="text-align: center;width: 100%;">
            {{ session("success") }}
        </div>
        @elseif(session("error"))
        <div class="alert alert-danger" role="alert" style="text-align: center;width: 100%;">
            {{ session("error") }}
        </div>
        @endif
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
