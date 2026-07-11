<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>سفرة – تسجيل الدخول / إنشاء حساب</title>

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>

    :root {
      --primary: #0A5474;
      --primary-dark: #083E57;
      --text-dark: #102A43;
      --text-muted: #7B8794;
      --card-bg: rgba(255, 255, 255, 0.95);
      --border-color: #E1E7EE;
      --shadow-strong: 0 30px 80px rgba(0, 0, 0, 0.35);
      --shadow-soft: 0 14px 40px rgba(6, 46, 66, 0.25);
      --radius: 22px;
      --input-radius: 14px;
    }

    body {
      font-family: "Cairo", sans-serif;
      direction: rtl;
      text-align: right;
      min-height: 100vh;

      /* الخلفية: صورة + بلور + Overlay */
      background-image:
        linear-gradient(rgba(3, 18, 28, 0.75), rgba(3, 18, 28, 0.85)),
        url('images/bus.jpg');
      background-size: cover;
      background-position: center;

      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px;
    }

    /* ---------- MAIN CARD ---------- */
    .auth-card {
      width: 460px;
      background: var(--card-bg);
      border-radius: var(--radius);
      padding: 40px 48px;
      box-shadow: var(--shadow-strong);
      backdrop-filter: blur(14px);
    }

    /* ---------- LOGO ---------- */
    .auth-logo {
      width: 64px;
      height: 64px;
      border-radius: 18px;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 26px;
      margin: 0 auto 20px;
    }

    /* ---------- TABS ---------- */
    .auth-tabs {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 26px;
    }

    .auth-tab {
      color: var(--text-muted);
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      padding-bottom: 6px;
      border-bottom: 3px solid transparent;
      transition: 0.25s;
    }

    .auth-tab.active {
      color: var(--primary-dark);
      border-bottom: 3px solid var(--primary);
    }

    /* ---------- TITLES ---------- */
    .auth-title {
      font-size: 24px;
      font-weight: 700;
      text-align: center;
      color: var(--primary-dark);
      margin-bottom: 6px;
    }

    .auth-subtitle {
      text-align: center;
      font-size: 14px;
      color: var(--text-muted);
      margin-bottom: 26px;
    }

    /* ---------- FORM INPUTS ---------- */
    .form-group {
      margin-bottom: 18px;
    }

    .form-label {
      font-size: 13px;
      font-weight: 500;
      color: var(--text-muted);
      margin-bottom: 6px;
      display: block;
    }

    .form-control {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid var(--border-color);
      border-radius: var(--input-radius);
      box-shadow: 0 10px 30px rgba(15, 35, 52, 0.08);
      font-size: 15px;
    }

    .input-group {
      position: relative;
    }

    .input-group i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 18px;
    }

    /* ---------- BTN ---------- */
    .btn-auth {
      width: 100%;
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 10px 0;
      border-radius: var(--input-radius);
      font-size: 17px;
      font-weight: 600;
      box-shadow: var(--shadow-soft);
      transition: 0.2s;
      cursor: pointer;
    }

    .btn-auth:hover {
      background: var(--primary-dark);
    }

    /* ---------- FOOTER LINK ---------- */
    .auth-switch {
      text-align: center;
      margin-top: 14px;
      font-size: 14px;
      color: var(--text-muted);
    }

    .auth-switch a {
      color: var(--primary);
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
    }

    .auth-switch a:hover {
      text-decoration: underline;
    }

    /* ---------- SHOW / HIDE FORMS ---------- */
    #signupForm, #loginForm {
      display: none;
    }

    #loginForm.active,
    #signupForm.active {
      display: block;
    }

    /* Responsive */
    @media (max-width: 500px) {
      .auth-card {
        width: 100%;
        padding: 30px 28px;
      }
    }

  </style>
</head>

<body>

<div class="auth-card">

  <div class="auth-logo">
    <i class="bi bi-geo-alt-fill"></i>
  </div>

  <!-- Tabs -->
  <div class="auth-tabs">
    <div class="auth-tab active" id="tab-login">تسجيل الدخول</div>
    <div class="auth-tab" id="tab-signup">إنشاء حساب</div>
  </div>

  <!-- LOGIN FORM -->
  <form id="loginForm" class="active" action="login.php" method="POST">
    <h2 class="auth-title">أهلاً بك مجدداً</h2>
    <p class="auth-subtitle">سجّل الدخول لمتابعة الحجوزات.</p>

    <div class="form-group">
      <label class="form-label">البريد الإلكتروني</label>
      <div class="input-group">
        <input type="email" class="form-control" name="email" placeholder="name@example.com">
        <i class="bi bi-envelope"></i>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">كلمة المرور</label>
      <div class="input-group">
        <input type="password" class="form-control" name="password" placeholder="••••••••">
        <i class="bi bi-shield-lock-fill"></i>
      </div>
    </div>

    <button class="btn-auth">تسجيل الدخول</button>

    <div class="auth-switch">
      لا تملك حساباً؟
      <a onclick="switchToSignup()">إنشاء حساب</a>
    </div>
  </form>

  <!-- SIGNUP FORM -->
  <form id="signupForm" action="signup.php" method="POST">
    <h2 class="auth-title">انضم لعائلة سفرة الآن!</h2>
    <p class="auth-subtitle">قم بإنشاء حسابك</p>

    <div class="form-group">
      <label class="form-label">الاسم الكامل</label>
      <div class="input-group">
        <input type="text" class="form-control" name="fullname" >
        <i class="bi bi-person"></i>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">البريد الإلكتروني</label>
      <div class="input-group">
        <input type="email" class="form-control" name="email">
        <i class="bi bi-envelope"></i>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">رقم الهاتف</label>
      <div class="input-group">
        <input type="tel" class="form-control" name="phone">
        <i class="bi bi-telephone"></i>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">كلمة المرور</label>
      <div class="input-group">
        <input type="password" class="form-control" name="password">
        <i class="bi bi-shield-lock-fill"></i>
      </div>
    </div>

    <button class="btn-auth">إنشاء حساب</button>

    <div class="auth-switch">
      لديك حساب بالفعل؟  
      <a onclick="switchToLogin()">تسجيل الدخول</a>
    </div>
  </form>

</div>

<!-- JS -->
<script>
  const tabLogin = document.getElementById("tab-login");
  const tabSignup = document.getElementById("tab-signup");

  const loginForm = document.getElementById("loginForm");
  const signupForm = document.getElementById("signupForm");

  function switchToSignup() {
    tabLogin.classList.remove("active");
    tabSignup.classList.add("active");
    loginForm.classList.remove("active");
    signupForm.classList.add("active");
  }

  function switchToLogin() {
    tabSignup.classList.remove("active");
    tabLogin.classList.add("active");
    signupForm.classList.remove("active");
    loginForm.classList.add("active");
  }

  tabLogin.onclick = switchToLogin;
  tabSignup.onclick = switchToSignup;
</script>

</body>
</html>
