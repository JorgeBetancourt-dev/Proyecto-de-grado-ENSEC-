<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Prototipo</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@700&family=Instrument+Sans:wght@400;600&display=swap">
</head>
<body>
    <div class="ms-login-page">
        <div class="ms-login-box">

            <!--Imagen doctor-->
            <div class="ms-login-imagen">
                <img src="vistas/assets/img/doctor_generico.png" alt="Doctor" class="ms-login-doctor-img">
            </div>

            <div class="ms-login-boxForm">
                <!--Título y logo-->
                <div class="ms-login-header">
                    <h1 class="ms-login-title">Bienvenido</h1>
                    <img src="vistas/assets/img/Logo_marieStopes.jpg" alt="MSI Bolivia" class="ms-login-logo-img">
                </div>

                <!--Formulario-->
                <form method="POST">
                    <div class="form-group">
                        <label for="ingUsuario">Usuario</label>
                        <input type="text" class="form-control ms-login-input" id="ingUsuario" placeholder="Usuario" name="ingUsuario" required>
                    </div>
                    <div class="form-group">
                        <label for="ingPassword">Contraseña</label>
                        <div class="ms-login-password">
                            <input type="password" class="form-control ms-login-input" id="ingPassword" placeholder="Contraseña" name="ingPassword" required>
                            <button type="button" class="ms-login-ojo" id="msVerPassword" aria-label="Mostrar contraseña" aria-pressed="false">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-block ms-login-btn">Ingresar</button>
                    <?php
                        $login = new ControladorUsuarios();
                        $login->crtIngresoUsuario();
                    ?>
                </form>
            </div>

        </div>
    </div>

    <script>
      document.getElementById('msVerPassword').addEventListener('click', function () {
        var campo = document.getElementById('ingPassword');
        var ver = campo.type === 'password';
        campo.type = ver ? 'text' : 'password';
        this.setAttribute('aria-pressed', ver);
        this.setAttribute('aria-label', ver ? 'Ocultar contraseña' : 'Mostrar contraseña');
      });
    </script>
</body>
</html>