<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Aplikasi Perpustakaan</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-body">

  @if(session('success'))
  @endif

  @if(session('error'))
  @endif

  <div id="popupModal" class="modal" aria-hidden="true" role="dialog">
    <div class="modal-content">
      <p id="modalText">Silahkan isi form pendaftaran!</p>
      <button type="button" id="closeModal" class="btn-close">OK</button>
    </div>
  </div>

  <div class="login-wrapper">
    <div class="login-box">
     <form method="POST" action="{{ route('register.post') }}" id="register-form">
      @csrf
      <h2>Daftar Akun</h2>

      @if ($errors->any())
        <div style="background:#fee2e2;padding:10px;border-radius:6px;margin-bottom:10px;color:#b91c1c;">
          <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <input name="name" type="text" placeholder="Nama" required>
      <input name="email" type="email" placeholder="Email" autocomplete="username" required>
      <input name="password" type="password" placeholder="Password" autocomplete="new-password" required>
      <input name="password_confirmation" type="password" placeholder="Konfirmasi Password" autocomplete="new-password" required>

      <select name="jenis_kelamin" style="margin-bottom:10px;padding:8px;border-radius:6px;border:1px solid #ccc; width: 100%;" required>
        <option value="">Pilih Jenis Kelamin</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
      
      <!-- Hybrid Captcha UI -->
      <div class="captcha-container" style="margin: 15px 0;">
          @if(isset($useGoogleCaptcha) && $useGoogleCaptcha)
              <!-- Google Recaptcha -->
              <script src="https://www.google.com/recaptcha/api.js" async defer></script>
              <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
          @else
              <!-- Math Captcha -->
              <div style="background: #f3f4f6; padding: 10px; border-radius: 6px; text-align: left;">
                <label style="font-weight: 600; font-size: 14px; margin-bottom: 5px; display: block;">Hitung: {{ $captchaData['num1'] ?? 0 }} {{ $captchaData['operator'] ?? '+' }} {{ $captchaData['num2'] ?? 0 }} = ?</label>
                  <input type="number" name="math_captcha" placeholder="Jawaban..." required style="margin:0; width: 100%;">
              </div>
          @endif
      </div>
      
      @if(session('debug_captcha'))
        <!-- <div style="font-size:10px; color:#ccc; text-align:center;">{{ session('debug_captcha') }}</div> -->
      @endif
      <!-- Consent Checkboxes -->
      <div style="margin: 15px 0; font-size: 13px; color: #374151; text-align: left;">
        <div style="display: flex; align-items: flex-start; margin-bottom: 10px;">
          <input type="checkbox" name="terms" id="terms" required style="margin-top: 3px; margin-right: 8px; width: auto;">
          <label for="terms" style="line-height: 1.4;">
            I have read and agree to perpusbaru's <a href="{{ route('terms') }}" target="_blank" style="color: #ea580c; text-decoration: underline;">Terms of Service</a> and <a href="{{ route('privacy') }}" target="_blank" style="color: #ea580c; text-decoration: underline;">Privacy Policy</a>
          </label>
        </div>
        

      </div>

      <button type="submit" class="btn-login">Daftar</button>

      <p class="text-center" style="margin-top:10px;">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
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

  // Client-side check to ensure passwords match
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    if (form) {
      form.addEventListener('submit', (e) => {
        const p1 = form.querySelector('input[name="password"]').value;
        const p2 = form.querySelector('input[name="password_confirmation"]').value;
        if (p1 !== p2) {
          e.preventDefault();
          showModal('Password dan konfirmasi tidak sama!');
        }
      });
    }
  });
</script>
</body>
</html>
