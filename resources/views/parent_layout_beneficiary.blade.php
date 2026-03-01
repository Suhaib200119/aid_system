
<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>@yield("title")</title>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset("cms_files/dist/font-awesome/css/font-awesome.min.css") }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset("cms_files/dist/adminlte/css/adminlte.min.css") }}">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- bootstrap rtl -->
    <link rel="stylesheet" href="{{ asset("cms_files/dist/adminlte/css/bootstrap-rtl.min.css") }}">
    <!-- template rtl version -->
    <link rel="stylesheet" href="{{ asset("cms_files/dist/adminlte/css/custom-style.css") }}">

</head>

<body class="hold-transition sidebar-mini">
  <div class="container">
    <header style="margin: 20px;background-color: #f8f9fa">
     <ul class="nav nav-pills">
        <li class="nav-item" style="float: right"><a href="#" class="nav-link active" aria-current="page"> اهلا بك  {{ Auth::guard('beneficiary')->user()->name }}</a></li>
        <li class="nav-item" ><a href="{{ route("home_page") }}" class="nav-link">الرئيسية</a></li>
        <li class="nav-item" ><a href="{{ route("add_member_form") }}" class="nav-link">إضافة بيانات الأسرة</a></li>
        <li class="nav-item"><a href="{{ route('beneficiary_family_index') }}" class="nav-link">عرض بيانات الأسرة</a></li>
        <li class="nav-item" style="float: left">
            <form action="{{ route("logout_beneficiary") }}" method="post">
                @csrf
                <input type="submit" value="تسجيل الخروج" class="btn btn-danger">
            </form>
        </li>
    </ul>
    </header>

    <br>
      @yield("content")
  </div>



    <!-- REQUIRED SCRIPTS -->

    <!-- jQuery -->
    <script src="{{ asset("cms_files/dist/jquery/jquery.min.js") }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset("cms_files/dist/bootstrap/js/bootstrap.bundle.min.js") }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset("cms_files/dist/adminlte/js/adminlte.min.js") }}"></script>
</body>
