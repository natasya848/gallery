<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/kasir.png') ?>">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <style>
    *{
        font-family:'Poppins','Montserrat',sans-serif;
        box-sizing:border-box;
    }

    body{
        background:linear-gradient(135deg,#fef9e7,#fdf2ce);
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#5d4e37;
    }

    #auth{
        width:100%;
        max-width:420px;
        background:#fff;
        padding:42px 36px;
        border-radius:22px;
        box-shadow:0 12px 35px rgba(244,208,63,.35);
        border:1px solid #f7dc6f;
        animation:fadeUp .5s ease;
    }

    @keyframes fadeUp{
        from{opacity:0;transform:translateY(15px)}
        to{opacity:1;transform:none}
    }

    .auth-logo img{
        max-width:140px;
        margin:0 auto 22px;
        display:block;
        filter:drop-shadow(0 4px 10px rgba(244,208,63,.4));
    }

    .form-group{
        position:relative;
    }

    .form-control{
        border-radius:30px;
        border:2px solid #f4d03f;
        padding-left:48px;
        font-weight:500;
        background:#fffdf2;
        transition:.25s;
    }

    .form-control:focus{
        border-color:#f7dc6f;
        box-shadow:0 0 0 4px rgba(244,208,63,.25);
    }

    .form-control-icon{
        position:absolute;
        left:16px;
        top:50%;
        transform:translateY(-50%);
        color:#f4b400;
        font-size:1.1rem;
    }

    .btn-primary{
        border-radius:30px;
        background:linear-gradient(135deg,#f4d03f,#f7dc6f);
        border:none;
        color:#5d4e37;
        font-weight:700;
        letter-spacing:.3px;
        padding:14px;
        box-shadow:0 6px 18px rgba(244,208,63,.4);
        transition:.25s ease;
    }

    .btn-primary:hover{
        transform:translateY(-2px);
        box-shadow:0 10px 26px rgba(244,208,63,.55);
        background:linear-gradient(135deg,#f7dc6f,#f9e79f);
    }

    .btn-primary:active{
        transform:scale(.96);
    }

    .text-gray-600{
        color:#8a7a5e;
    }

    .text-gray-600 a{
        color:#f4b400;
        font-weight:600;
        text-decoration:none;
    }

    .text-gray-600 a:hover{
        text-decoration:underline;
    }

    .alert-danger{
        background:#fff7cc;
        border:1px solid #f7dc6f;
        color:#a67c00;
        border-radius:14px;
        font-weight:600;
    }

    #math-captcha{
        background:#fffbe6;
        border:2px dashed #f4d03f;
        padding:14px;
        border-radius:14px;
    }

    .g-recaptcha{
        transform:scale(.95);
        transform-origin:left;
    }

    @media(max-width:768px){
        #auth{
            padding:34px 26px;
            margin:20px;
        }
        .auth-logo img{
            max-width:120px;
        }
    }
</style>
</head>

<body>
    <div id="auth">

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form id="login-form" action="<?= base_url('login/aksi_login') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="correct_answer" id="correct-answer">
            <input type="hidden" name="math_answer" id="user-answer">

            <div class="form-group position-relative mb-3">
                <input type="email" name="email" class="form-control form-control-lg ps-5" placeholder="Email" required autocomplete="email">
                <i class="bi bi-envelope form-control-icon"></i>
            </div>
            <div class="form-group position-relative mb-3">
                <input type="password" name="pswd" class="form-control form-control-lg ps-5" placeholder="Password" required autocomplete="current-password">
                <i class="bi bi-shield-lock form-control-icon"></i>
            </div>
            <!-- <div class="text-end mt-2">
                <p class="text-gray-600">
                    <a href="<?= base_url('home/resetp') ?>" class="text-decoration-none">Lupa sandi?</a>
                </p>
            </div> -->

            <div class="g-recaptcha mb-3" data-sitekey="6LdWfJErAAAAAKEGQ9kUi0eF2Y3RxPPXoqu8ytdT"></div>

            <div id="math-captcha" class="mt-3" style="display: none;">
                <label id="math-question" class="form-label fw-bold"></label>
                <input type="number" id="math-answer" class="form-control" placeholder="Jawaban Anda">
            </div>

            <button type="button" onclick="validateCaptcha()" class="btn btn-primary btn-block btn-lg shadow-lg mt-4 w-100">Log in</button>
        </form>

        <div class="text-center mt-4 text-lg fs-6">
            <p class="text-gray-600">Belum memiliki akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
        </div>
    </div>

    <script>
        function validateCaptcha() {
            var response = grecaptcha.getResponse();
            if (response.length === 0) {
                alert("Please complete the CAPTCHA before submitting.");
            } else {
                document.getElementById('login-form').submit();
            }
        }
    </script>
    <script>
    let correctAnswer;

    function generateMathCaptcha() {
        const a = Math.floor(Math.random() * 10);
        const b = Math.floor(Math.random() * 10);
        const ops = ['+', '-'];
        const op = ops[Math.floor(Math.random() * ops.length)];
        const question = `Berapa hasil dari ${a} ${op} ${b}?`;
        document.getElementById('math-question').innerText = question;
        correctAnswer = op === '+' ? a + b : a - b;
        document.getElementById('correct-answer').value = correctAnswer;
    }

    function validateCaptcha() {
        if (!navigator.onLine) {
            const userAnswer = parseInt(document.getElementById('math-answer').value);
            document.getElementById('user-answer').value = userAnswer;

            if (isNaN(userAnswer) || userAnswer !== correctAnswer) {
                alert("Jawaban soal matematika salah. Silakan coba lagi.");
                generateMathCaptcha();
            } else {
                document.getElementById('login-form').submit();
            }
        } else {
            const response = grecaptcha.getResponse();
            if (response.length === 0) {
                alert("Please complete the CAPTCHA before submitting.");
            } else {
                document.getElementById('login-form').submit();
            }
        }
    }

    window.addEventListener('load', function () {
        if (!navigator.onLine) {
            document.getElementById('math-captcha').style.display = 'block';
            generateMathCaptcha();
        }
    });
</script>

</body>
</html>
