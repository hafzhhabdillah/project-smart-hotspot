<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f5f5f5">
  <title>Connect • Smart Hotspot</title>
  <style>
    :root{color-scheme:light;--ink:#171717;--muted:#777;--line:#e7e7e7;--paper:#f5f5f5}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;background:var(--paper);color:var(--ink);font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;display:flex;flex-direction:column}
    .topline{height:5px;background:#171717;width:100%}
    .topbar{height:76px;padding:0 clamp(22px,5vw,64px);display:flex;align-items:center;justify-content:space-between}
    .brand{display:flex;align-items:center;gap:11px;color:var(--ink);text-decoration:none;font-size:14px;font-weight:700;letter-spacing:-.35px}
    .brand-mark{width:34px;height:34px;border-radius:10px;background:#fff;border:1px solid #e6e6e6;display:grid;place-items:center;font-size:11px;font-weight:800;letter-spacing:-.8px}
    .top-note{font-size:10px;color:#777;letter-spacing:.08em;text-transform:uppercase}
    main{flex:1;display:grid;place-items:center;padding:34px 18px 54px}
    .card{width:min(100%,430px);background:#fff;border:1px solid var(--line);border-radius:18px;padding:34px 32px 30px;box-shadow:0 14px 40px rgba(0,0,0,.045)}
    .card-brand{display:flex;align-items:center;gap:12px;margin-bottom:27px}
    .card-brand .brand-mark{width:38px;height:38px;border-radius:11px;font-size:13px}
    h1{font-size:23px;line-height:1.2;letter-spacing:-.8px;margin:0 0 8px;font-weight:750}
    .intro{font-size:12px;line-height:1.6;color:var(--muted);margin:0 0 26px}
    label{display:block;font-size:11px;font-weight:650;margin:0 0 8px}
    .field{margin-bottom:17px}
    input{width:100%;height:43px;border:1px solid var(--line);border-radius:9px;padding:0 12px;font:inherit;font-size:12px;color:var(--ink);outline:none;background:#fff}
    input:focus{border-color:#777;box-shadow:0 0 0 3px rgba(0,0,0,.045)}
    .password-wrap{position:relative}
    .password-wrap input{padding-right:62px}
    .toggle{position:absolute;right:11px;top:50%;transform:translateY(-50%);border:0;background:none;color:#555;font:inherit;font-size:10px;font-weight:650;cursor:pointer}
    .error{margin:0 0 16px;padding:11px 12px;border-radius:9px;background:#f4f4f4;color:#343434;font-size:11px;line-height:1.5}
    .error:empty{display:none}
    .submit{width:100%;height:44px;border:0;border-radius:9px;background:#1d1d1d;color:white;font:inherit;font-size:12px;font-weight:650;cursor:pointer;transition:background .2s,transform .2s}
    .submit:hover{background:#333}.submit:active{transform:translateY(1px)}
    .arrow{font-size:15px;margin-left:7px;vertical-align:-1px}
    .divider{height:1px;background:#eee;margin:24px 0 17px}
    .help-title{font-size:10px;font-weight:650;margin:0 0 6px}
    .help{font-size:10px;line-height:1.6;color:#888;margin:0}
    footer{padding:0 clamp(22px,5vw,64px) 22px;display:flex;justify-content:space-between;gap:16px;color:#888;font-size:9px}
    @media(max-width:480px){.topbar{height:64px}.card{padding:28px 23px 24px}.card-brand{margin-bottom:23px}footer{font-size:8px}}
  </style>
</head>
<body>
  <div class="topline"></div>
  <header class="topbar">
    <a class="brand" href="#" aria-label="Smart Hotspot">
      <span class="brand-mark">SH</span><span>Smart Hotspot</span>
    </a>
    <span class="top-note">User Portal</span>
  </header>

  <main>
    <section class="card" aria-labelledby="page-title">
      <div class="card-brand">
        <span class="brand-mark">SH</span>
      </div>
      <h1 id="page-title">Welcome to<br>Smart Hotspot</h1>
      <p class="intro">Enter your credentials to get connected.</p>

      <form name="login" action="$(link-login-only)" method="post">
        <input type="hidden" name="dst" value="$(link-orig)">
        <input type="hidden" name="popup" value="true">

        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" value="$(username)" placeholder="Enter your username" autocomplete="username" required autofocus>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="password-wrap">
            <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button class="toggle" type="button" id="togglePassword" aria-label="Show password">Show</button>
          </div>
        </div>

        <div class="error" role="alert">$(if error)$(error)$(endif)</div>
        <button class="submit" type="submit">Connect <span class="arrow">→</span></button>
      </form>

      <div class="divider"></div>
      <p class="help-title">Having trouble connecting?</p>
      <p class="help">Check that Wi-Fi is on, or contact the network administrator for help.</p>
    </section>
  </main>

  <footer>
    <span>Smart Hotspot · Network access</span>
    <span>Use the credentials provided by your administrator.</span>
  </footer>

  <script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');
    toggleButton.addEventListener('click', () => {
      const visible = passwordInput.type === 'password';
      passwordInput.type = visible ? 'text' : 'password';
      toggleButton.textContent = visible ? 'Hide' : 'Show';
      toggleButton.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    });
  </script>
</body>
</html>
