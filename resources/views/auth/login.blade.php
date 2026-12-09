<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk – LMS MA Ar-Rahma</title>
    <link rel="shortcut icon" href="{{ asset('lms/assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/lms.css') }}">
</head>
<body class="lms-bg">
<section class="section-padding fix">
  <div class="container"><div class="row justify-content-center"><div class="col-md-8 col-lg-5">
    <div class="lms-card lms-form">
      <div class="text-center mb-4">
        <span class="lms-logo">MA <b>Ar-Rahma</b></span>
        <p class="mt-2 mb-0">Masuk ke Learning Management System</p>
      </div>
      <form method="POST" action="{{ route('login.demo') }}">
        @csrf
        <label>Masuk sebagai</label>
        <div class="d-flex gap-4 mb-3">
          <label class="d-flex align-items-center gap-2" style="font-weight:400">
            <input type="radio" name="role" value="siswa" class="form-check-input mt-0" checked> Siswa
          </label>
          <label class="d-flex align-items-center gap-2" style="font-weight:400">
            <input type="radio" name="role" value="guru" class="form-check-input mt-0"> Guru
          </label>
        </div>

        <label for="username">NISN / NIP</label>
        <input type="text" id="username" name="username" class="form-control mb-3" placeholder="Masukkan NISN atau NIP">

        <label for="password">Kata sandi</label>
        <input type="password" id="password" name="password" class="form-control mb-4" placeholder="Masukkan kata sandi">

        <button type="submit" class="theme-btn w-100 justify-content-center">Masuk <i class="fa-solid fa-arrow-right"></i></button>
        <p class="small text-center mt-3 mb-0">Mode tampilan: belum terhubung ke database.</p>
      </form>
    </div>
  </div></div></div>
</section>
</body>
</html>