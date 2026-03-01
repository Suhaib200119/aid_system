<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>الصفحة الرئيسية</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('cms_files/dist/font-awesome/css/font-awesome.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('cms_files/dist/adminlte/css/adminlte.min.css') }}">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- bootstrap rtl -->
    <link rel="stylesheet" href="{{ asset('cms_files/dist/adminlte/css/bootstrap-rtl.min.css') }}">
    <!-- template rtl version -->
    <link rel="stylesheet" href="{{ asset('cms_files/dist/adminlte/css/custom-style.css') }}">

</head>

<body>

    <section class="vh-100">
        <div class="container-fluid h-custom">
            <div class="row d-flex justify-content-center align-items-center h-100">

                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                    <div style="width: 400px; margin: 100px auto;">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert" style="text-align: center;width: 100%;">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="alert alert-primary" role="alert" style="text-align: center;width: 100%;">
                            أهلا وسهلا بكم في صفحة تسجيل الدخول لموظفين المؤسسة
                        </div>
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputEmail1">البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">كلمة المرور</label>
                                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                        </form>
                        {{-- <a href="{{ route('login') }}"> إنشاء حساب موظف جديد</a> --}}
                        <div class="text-center text-lg-start mt-4 pt-2">
                            <p class="small fw-bold mt-2 pt-1 mb-0">
                                تسجيل الدخول ك مستفيد
                                <a href="{{ route('login_beneficiary') }}" style="link-danger">تسجيل الدخول</a>
                            </p>

                            <p class="small fw-bold mt-2 pt-1 mb-0">
                                إنشاء حساب كمستفيد جديد ؟
                                <a href="{{ route('create_account_beneficiaery') }}" style="link-danger">إنشاء حساب</a>
                            </p>

                        </div>
                    </div>




                </div>
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/draw2.webp"
                        class="img-fluid" alt="Sample image">
                </div>
            </div>
        </div>
        <div
            class="d-flex flex-column flex-md-row text-center text-md-start justify-content-between py-4 px-4 px-xl-5 bg-primary">
            <!-- Copyright -->
            <div class="text-white mb-3 mb-md-0">
                كل الحقوق محفوظة لدى المهندس صهيب أبو شعر
            </div>
            <!-- Copyright -->

            <!-- Right -->
            <div>

            </div>
            <!-- Right -->
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
