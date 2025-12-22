<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>SIG JB - Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"> <!-- [web:2] -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"> <!-- [web:2] -->

  <style>
    :root {
      --primary: #1573ff;
      --bg-card: #ffffff;
      --bg-page: #f5eee6;
      --input-bg: #e6e6e6;
      --text-light: #888;
      --radius-card: 18px;
      --shadow-card: 0 18px 35px rgba(0,0,0,.08);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Lexend', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;

      position: relative;
      background-color: #f5eee6;
      overflow: hidden;
}

@keyframes slideInUp {
  0% {
    transform: translateY(40px);
    opacity: 0;
  }
  100% {
    transform: translateY(0);
    opacity: 1;
  }
}

.campanha-slogan {
  margin: 4px 0 0;
  font-size: 0.8rem;
  color: #999;

  animation: slideInUp 3.4s ease-out forwards;
}

body::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url("papo.png");
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center center;
  opacity: 1;
  z-index: -1;
}

.login-wrapper {
  position: relative;
  overflow: hidden;
  z-index: 1;
}

.frutas-bg {
  position: absolute;
  inset: 0;
  z-index: 2;
  pointer-events: none;
}

.fruta-item {
  position: absolute;
  pointer-events: auto;
  opacity: 0;
  transform: scale(0.8);
  transition: opacity .5s ease, transform .5s ease;
}
.fruta-item.show {
  opacity: 1;
  transform: scale(1);
}

.login-left,
.login-right {
  position: relative;
  z-index: 1;
}

.fruta-item img {
  width: 90px;
  opacity: 0.5;
  filter: drop-shadow(0 8px 12px rgba(0,0,0,.25));
}

.fruta-item:hover img {
  opacity: 1;        
}
.fruta-item::after {
  content: attr(data-fruta);
  position: absolute;
  left: 50%;
  bottom: 100%;
  transform: translateX(-50%) translateY(-8px);
  background: rgba(0,0,0,0.8);
  color: #fff;
  padding: 4px 8px;
  border-radius: 999px;
  font-size: 0.7rem;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: opacity .15s ease, transform .15s ease;
}

.fruta-item:hover::after {
  opacity: 1;
  transform: translateX(-50%) translateY(-4px);
}

.tip-right::after {
  top: 50%;
  left: 120%;
  bottom: auto;
  transform: translateY(-50%) translateX(8px);
}

.tip-left::after {
  top: 30%;
  right: 20%;
  left: auto;
  bottom: auto;
  transform: translateY(-50%) translateX(-8px);
}

.tip-bottom::after {
  left: 80%;
  top: 100%;
  bottom: auto;
  transform: translateX(-50%) translateY(8px);
}

.fruta-1  { bottom: -7%;   left: 0%; }
.fruta-2  { bottom: -7%;   left: 25%; }
.fruta-3  { top: -5%;  left: 20%; }
.fruta-4  { top: 40%;  left: -5%; }
.fruta-5  { top: -5%;  right: -2%; }
.fruta-6  { bottom: -7%;  right: 15%; }
.fruta-7  { top: -2%; left: -2%; }
.fruta-8  { bottom: -7%; left: 44%; }
.fruta-9  { bottom: -5%; right: -3%; }
.fruta-10 { bottom: -7%; left: 10%; }
.fruta-11 { top: -5%;  right: 46%; }


.login-wrapper {
  width: 100%;
  max-width: 750px;
  background: rgba(255,255,255,0.96);
  backdrop-filter: blur(4px);
  border-radius: 18px;
  box-shadow: 0 18px 35px rgba(0,0,0,.08);
  padding: 32px 40px;
  display: grid;
  grid-template-columns: 1.05fr 1fr;
  column-gap: 32px;
}

    .login-left {
        position: relative;
        border-right: 1px solid rgba(0,0,0,.05);
        padding-right: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .login-left img {
      max-width: 100%;
      height: auto;
      display: block;
    }

    .campanha-texto {
      margin-top: 18px;
      font-size: 0.80rem;
      line-height: 1.5;
      color: #000000ff;
    }

    .login-right {
      padding-left: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .brand-logo {
      margin-bottom: 28px;
      display: flex;
      justify-content: flex-start;
    }

    .brand-logo img {
      height: 80px;
      width: auto;
    }



    .login-title .campanha-slogan{
      margin-bottom: 22px;
      color: #f50000ff
    }

    .login-title h1 {
      font-size: 1.05rem;
      font-weight: 500;
      color: #777;
      margin: 0;
    }

    .input-group-login {
      margin-bottom: 14px;
    }

    .input-group-login .input-icon {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 0.9rem;
      color: #888;
    }

    .input-group-login input {
      width: 100%;
      border-radius: 40px;
      border: none;
      padding: 12px 18px 12px 40px;
      background: var(--input-bg);
      font-size: 0.9rem;
      outline: none;
    }

    .input-group-login input::placeholder {
      color: #aaa;
    }

    .input-help {
      font-size: 0.75rem;
      color: var(--text-light);
      text-align: center;
      margin-bottom: 24px;
    }

    .btn-login {
      width: 100%;
      border-radius: 40px;
      border: none;
      background: var(--primary);
      color: #fff;
      padding: 12px 10px;
      font-weight: 600;
      font-size: 0.95rem;
      box-shadow: 0 12px 24px rgba(21,115,255,.35);
      transition: background .2s, transform .1s, box-shadow .2s;
    }

    .btn-login:hover {
      background: #0f63dd;
      transform: translateY(-1px);
      box-shadow: 0 14px 28px rgba(21,115,255,.4);
    }

    .link-forgot {
      margin-top: 18px;
      font-size: 0.85rem;
      color: #777;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .link-forgot i {
      margin-right: 8px;
      font-size: 0.9rem;
    }

    .faixa-frutas {
      margin-top: 20px;
      padding-top: 12px;
      border-top: 1px solid rgba(0,0,0,.05);
      display: flex;
      flex-wrap: wrap;
      gap: 6px 12px;
      font-size: 0.75rem;
      color: #8b704f;
    }

    .faixa-frutas span::before {
      content: "• ";
    }

    .login-footer {
      margin-top: 30px;
      font-size: 0.78rem;
      color: #666;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      row-gap: 10px;
    }

    .login-footer .version {
      color: #26a442;
      font-weight: 500;
    }

    .badge-cor-ano {
      padding: 4px 10px;
      border-radius: 999px;
      background: #d9e7f0;
      color: #355067;
      font-size: 0.7rem;
      font-weight: 500;
    }

    @media (max-width: 900px) {
      .login-wrapper {
        grid-template-columns: 1fr;
        row-gap: 30px;
        padding: 32px 20px;
      }
      .login-left {
        border-right: none;
        border-bottom: 1px solid rgba(0,0,0,.05);
        padding-right: 0;
        padding-bottom: 24px;
      }
      .login-right {
        padding-left: 0;
        padding-top: 8px;
      }
      .brand-logo {
        justify-content: center;
      }
      .login-footer {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>

  <div class="login-wrapper">

    <div class="frutas-bg">
  <div class="fruta-item fruta-1" data-fruta="Caju - Ceará">
    <img src="frutas/caju.png" alt="Caju">
  </div>
  <div class="fruta-item fruta-2" data-fruta="Mangaba - Alagoas">
    <img src="frutas/mangaba.png" alt="Mangaba">
  </div>
  <div class="fruta-item fruta-3 tip-bottom" data-fruta="Graviola - Paraíba">
    <img src="frutas/graviola.png" alt="Graviola">
  </div>
  <div class="fruta-item fruta-4 tip-right" data-fruta="Umbu Cajá - Bahia">
    <img src="frutas/umbu_caja.png" alt="Umbu Cajá">
  </div>
  <div class="fruta-item fruta-5 tip-left" data-fruta="Melão - Rio Grande do Norte">
    <img src="frutas/melao.png" alt="Melão">
  </div>
  <div class="fruta-item fruta-6" data-fruta="Bacuri - Maranhão">
    <img src="frutas/bacuri.png" alt="Bacuri">
  </div>
  <div class="fruta-item fruta-7 tip-bottom" data-fruta="Laranja - Sergipe">
    <img src="frutas/laranja.png" alt="Laranja">
  </div>
  <div class="fruta-item fruta-8" data-fruta="Uva - Pernambuco">
    <img src="frutas/uva.png" alt="Uva">
  </div>
  <div class="fruta-item fruta-9 tip-left" data-fruta="Pinha - Paraíba">
    <img src="frutas/pinha.png" alt="Pinha">
  </div>
  <div class="fruta-item fruta-10" data-fruta="Jaca - Alagoas">
    <img src="frutas/jaca.png" alt="Jaca">
  </div>
  <div class="fruta-item fruta-11 tip-bottom" data-fruta="Maracujá da Caatinga - Piauí">
    <img src="frutas/maracuja_caatinga.png" alt="Maracujá da Caatinga">
  </div>
</div>

    <div class="login-left">
      <img src="loglog.png" alt="Um legado de excelência.">

      <p class="campanha-texto">
        Nordeste, terra fértil em cores, sabores e histórias.  
        Em 2026, celebramos as raízes e os caminhos da Gráfica JB
        com uma homenagem a cada fruta, a cada estado, a cada inspiração.
      </p>
    </div>

    <div class="login-right">
      <div class="brand-logo">
        <img src="logo_jb_azul.png" alt="Gráfica JB">
      </div>

      <div class="login-title">
        <p class="campanha-slogan">
          Impressões que nascem da terra e ganham o Nordeste.
        </p>
      </div>

      <form method="post" action="valida.php">
        <div class="input-group-login position-relative">
          <span class="input-icon">
            <span class="fas fa-user"></span>
          </span>
          <input type="text" name="usuario" placeholder="Nome" autocomplete="username">
        </div>

        <div class="input-group-login position-relative">
          <span class="input-icon">
            <span class="fas fa-lock"></span>
          </span>
          <input type="password" name="senha" placeholder="Senha" autocomplete="current-password">
        </div>

        <div class="input-help">
          Sua senha é criptografada e totalmente segura
        </div>

        <button type="submit" class="btn-login">
          ACESSAR
        </button>
      </form>

      <div class="link-forgot">
        <i class="fas fa-lock"></i>
        <span>Esqueci minha senha</span>
      </div>
      <div class="login-footer">
        <div>
          <span class="mr-1">💻</span>
          <span>Acesso via Windows</span>
        </div>
        <div class="d-flex align-items-center">
          <span class="version">
            v3.3.5 / bc4629fec
          </span>
        </div>
      </div>

    </div>
  </div>

  <!-- JS (opcional) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script> <!-- [web:2] -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script> <!-- [web:16] -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script> <!-- [web:2] -->
</body>

<script>
  $(function () {
    var delayInicial = 800;
    var passo = 300;

    // animação inicial das frutas
    $('.fruta-item').each(function (i, el) {
      setTimeout(function () {
        $(el).addClass('show');
      }, delayInicial + i * passo);
    });

    var maxOffsetX = 60; // pixels
    var maxOffsetY = 40; // pixels

    function mexerFrutas() {
      $('.fruta-item').each(function () {
        var offsetX = (Math.random() * 2 - 1) * maxOffsetX;
        var offsetY = (Math.random() * 2 - 1) * maxOffsetY;

        var $this = $(this);
        if (!$this.data('base-transform')) {
          var current = $this.css('transform');
          if (!current || current === 'none') {
            current = '';
          }
          $this.data('base-transform', current);
        }

        var base = $this.data('base-transform') || '';
        $this.css('transform', base + ' translate(' + offsetX + 'px,' + offsetY + 'px)');
      });
    }

    function resetFrutas() {
      $('.fruta-item').each(function () {
        var $this = $(this);
        var base = $this.data('base-transform') || '';
        $this.css('transform', base);
      });
    }

    // --------- DISPARAR AO DIGITAR ---------
    $('input[name="usuario"], input[name="senha"]').on('input', function () {
      mexerFrutas();
      // se quiser que volte depois de um tempo:
      // clearTimeout(window._resetFrutasTimer);
      // window._resetFrutasTimer = setTimeout(resetFrutas, 400);
    });
  });
</script>

</html>
