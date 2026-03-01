<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>صفحة تسجيل الدخول</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
  <div style="width: 400px; margin: 100px auto;">
    @if(session("success"))
      <div class="alert alert-success" role="alert" style="text-align: center;width: 100%;">
        {{ session("success") }}
    </div>
    @endif
        <div class="alert alert-primary" role="alert" style="text-align: center;width: 100%;">
    أهلا وسهلا بكم في صفحة تسجيل الدخول لموظفين المؤسسة
    </div>
      <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="exampleInputEmail1">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">كلمة المرور</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
        </div>
<br>
        <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
    </form>
  </div>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
