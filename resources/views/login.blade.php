<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Modal</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-body">

  @if(session('success'))
  <!-- <div class="alert alert-success">{{ session('success') }}</div> -->
  @endif

  @if(session('error'))
  <!-- <div class="alert alert-danger">{{ session('error') }}</div> -->
  @endif

  <div id="popupModal" class="modal" aria-hidden="true" role="dialog">
    <div class="modal-content">
      <p id="modalText">Silahkan masukkan username dan password terlebih dahulu!</p>
      <button type="button" id="closeModal" class="btn-close">OK</button>
    </div>
  </div>
  <div class="login-wrapper">
    <div class="login-box">
     <form method="POST" action="{{ url('/login') }}" id="login-form">
      @csrf
      <h2>Silakan Login</h2>

      <input id="username" name="username" type="text" placeholder="Username" autocomplete="username">
      <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
          <label style="font-size: 13px; color: #374151; display: flex; align-items: center; gap: 5px;">
              <input type="checkbox" name="remember" id="remember" style="width: auto; margin: 0;"> Remember Me
          </label>
          <a href="{{ route('password.request') }}" style="font-size: 12px; color: #666; text-decoration: none;">Lupa Password?</a>
      </div>

      <!-- Hybrid Captcha UI -->
      <div class="captcha-container" style="margin: 15px 0;">
          @if(isset($useGoogleCaptcha) && $useGoogleCaptcha)
              <!-- Google Recaptcha -->
              <script src="https://www.google.com/recaptcha/api.js" async defer></script>
              <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
          @else
              <!-- Math Captcha -->
              <div style="background: #f3f4f6; padding: 10px; border-radius: 6px; text-align: left;">
                  <label style="font-weight: 600; font-size: 14px; margin-bottom: 5px; display: block;">
                    Hitung: {{ $captchaData['num1'] ?? 0 }} {{ $captchaData['operator'] ?? '+' }} {{ $captchaData['num2'] ?? 0 }} = ? 
                  </label>
                  <input type="number" name="math_captcha" placeholder="Jawaban..." required style="margin:0; width: 100%;">
              </div>
          @endif
      </div>

      <button type="submit" class="btn-login" id="loginBtn">Login</button>

      <p style="font-size: 11px; color: #6b7280; text-align: center; margin-top: 15px; line-height: 1.4;">
          By logging in, you agree to perpusbaru's <a href="{{ route('terms') }}" target="_blank" style="color: #ea580c; text-decoration: underline;">Terms of Service</a> and <a href="{{ route('privacy') }}" target="_blank" style="color: #ea580c; text-decoration: underline;">Privacy Policy</a>.
      </p>

      <p class="text-center" style="margin-top:10px;">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </form>
  </div>
</div>
<script src="{{ asset('js/js.js') }}"></script>
<script>
  @if(session('error'))
  document.addEventListener('DOMContentLoaded', () => {
    showModal("{{ session('error') }}");
  });
  @endif

  @if(session('success'))
  document.addEventListener('DOMContentLoaded', () => {
    showModal("{{ session('success') }}", true);
  });
  @endif
</script>
</body>
</html>
