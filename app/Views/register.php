<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/kasir.png') ?>">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css'); ?>">
  
  <style>
    body {
      background: linear-gradient(to bottom right, #FFF8E1, #FFFFFF);
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Nunito', sans-serif;
    }

    #auth {
      max-width: 450px;
      width: 100%;
      background: rgba(255, 255, 255, 0.97);
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(255, 224, 130, 0.45);
      border: 1px solid #FFE082;
    }

    .auth-logo img {
      max-width: 170px;
      display: block;
      margin: 0 auto 25px;
    }

    .form-control {
      border-radius: 30px;
      border: 1px solid #F9D15B;
      padding-left: 45px;
    }

    .form-control:focus {
      border-color: #F4B400;
      box-shadow: 0 0 6px rgba(244, 180, 0, 0.4);
    }

    .form-control-icon i {
      color: #F4B400;
    }

    .btn-primary {
      border-radius: 30px;
      background-color: #F9D15B;
      border: none;
      color: #5D4037;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #FBC02D;
      color: #3E2723;
      transform: translateY(-1px);
    }

    .btn-danger {
      border-radius: 30px;
      background-color: #FBC02D;
      border: none;
      color: #4E342E;
      font-weight: 700;
    }

    .btn-danger:hover {
      background-color: #F9A825;
    }

    .text-gray-600 a {
      color: #F4B400;
      font-weight: 600;
      text-decoration: underline;
    }

    .step {
      display: none;
    }

    .step.active {
      display: block;
    }

    .warning-box {
      background: #FFF9C4;
      color: #8D6E00;
      padding: 10px;
      border: 1px solid #FFF176;
      border-radius: 8px;
      margin-top: 8px;
      font-size: 14px;
    }

    .btn-outline-primary,
    .btn-outline-success {
      border-radius: 30px;
      border: 2px solid #F9D15B;
      color: #6D4C41;
      background: #FFFDE7;
      transition: 0.25s ease;
    }

    .btn-outline-primary:hover,
    .btn-outline-success:hover {
      background-color: #FFF8E1;
    }

    .btn input[type="radio"]:checked ~ * {
      color: #3E2723 !important;
      font-weight: 700;
    }

    label.btn:has(input[type="radio"]:checked) {
      background-color: #F9D15B !important;
      border-color: #F4B400;
      box-shadow: 0 4px 10px rgba(244, 180, 0, 0.4);
    }

    .btn i {
      transition: transform 0.3s ease;
    }

    .btn input[type="radio"]:checked ~ i {
      transform: scale(1.2);
    }

    @media (max-width: 768px) {
      #auth {
        margin: 1rem;
        padding: 30px 22px;
      }

      .auth-logo img {
        max-width: 140px;
      }
    }

  </style>
</head>
<body>
  
  <div id="auth">

    <?php if(session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('register/aksi_register') ?>" method="POST">
      <?= csrf_field(); ?>

      <!-- STEP 1 -->
      <div id="step-1" class="step active">

        <div class="form-group position-relative has-icon-left mb-3">
          <input type="text" name="username" class="form-control form-control-lg"
                placeholder="Username" required>
          <div class="form-control-icon">
            <i class="bi bi-person-badge"></i>
          </div>
        </div>

        <div class="form-group position-relative has-icon-left mb-3">
          <input type="email" name="email" class="form-control form-control-lg"
                placeholder="Email" required>
          <div class="form-control-icon">
            <i class="bi bi-envelope"></i>
          </div>
        </div>

        <div class="form-group position-relative has-icon-left mb-3">
          <input type="password" name="password" class="form-control form-control-lg"
                placeholder="Password" required>
          <div class="form-control-icon">
            <i class="bi bi-shield-lock"></i>
          </div>
        </div>

        <div id="password-warning" class="warning-box" style="display:none;">
          <i class="bi bi-exclamation-triangle-fill"></i>
          Password harus mengandung minimal satu angka
        </div>

        <button type="button"
                class="btn btn-primary btn-block btn-lg mt-4"
                onclick="validateAndNext()">Lanjut</button>
      </div>

      <!-- STEP 2 -->
      <div id="step-2" class="step">

        <div class="form-group position-relative has-icon-left mb-3">
          <input type="text" name="nama_lengkap" class="form-control form-control-lg"
                placeholder="Nama Lengkap" required>
          <div class="form-control-icon">
            <i class="bi bi-person"></i>
          </div>
        </div>

        <div class="form-group position-relative has-icon-left mb-3">
          <textarea name="alamat" class="form-control form-control-lg"
                    placeholder="Alamat Lengkap" rows="3" required></textarea>
          <div class="form-control-icon">
            <i class="bi bi-geo-alt"></i>
          </div>
        </div>

        <button type="submit"
                class="btn btn-danger btn-block btn-lg rounded-pill mt-4">
          Daftar
        </button>
      </div>

      </form>


    <div class="text-center mt-4 text-lg fs-6">
      <p class='text-gray-600'>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
    let currentStep = 1;

    function nextStep(step) {
      document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
      document.getElementById('step-' + step).classList.add('active');
    }

    function validateAndNext() {
      if (currentStep === 1) {
        var password = document.querySelector('input[name="password"]').value;
        var warning = document.getElementById('password-warning');
        var pattern = /\d/;

        if (!pattern.test(password)) {
          warning.style.display = "block";
          return;
        } else {
          warning.style.display = "none";
        }

        document.querySelector('input[name="username"]').removeAttribute('required');
        document.querySelector('input[name="email"]').removeAttribute('required');
        document.querySelector('input[name="password"]').removeAttribute('required');
      }

      currentStep++;
      nextStep(currentStep);
    }
</script>   
</body>
</html>
