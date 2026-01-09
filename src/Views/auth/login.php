<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · ProjectGest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<div class="card"></div>



<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" 
     style="background: linear-gradient(90deg, #16a34a, #1d4ed8);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?=BASE_URL?>">ProjectGest</a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?=BASE_URL?>auth/register" class="nav-link">Registro</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- LOGIN CARD -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm"
            style="background-color: #a7d7a9; border-radius: 15px;">
            
            <div class="card-body p-4">
                <h2 class="text-center mb-4"
                    style="color: #2f7d32; font-weight: 600;">
                    Iniciar sesión
                </h2>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label"
                               style="color:#2f7d32;">
                            Email
                        </label>
                        <input 
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            style="background:#eaf6ea; border:1px solid #2f7d32;"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label"
                               style="color:#2f7d32;">
                            Contraseña
                        </label>
                        <input 
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            style="background:#eaf6ea; border:1px solid #2f7d32;"
                            required
                        >
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit"
                            class="btn"
                            style="
                                background-color:#2f7d32;
                                color:white;
                                font-weight:600;
                                border-radius:20px;
                            ">
                            Iniciar sesión
                        </button>
                    </div>
                </form>

                <p class="text-center mt-3 mb-0" style="color:#2f7d32;">
                    ¿No tienes cuenta?
                    <a href="<?=BASE_URL?>auth/register"
                       style="color:#1b5e20; font-weight:600;">
                        Regístrate
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>


<!-- FOOTER -->
<body style="margin:0; min-height:100vh; display:flex; flex-direction:column;">

    <div style="flex:1;"></div>

    <footer class="py-3 text-center"
        style="background: linear-gradient(90deg, #16a34a, #1d4ed8);">
        <div class="container">
            <small style="color: white; font-weight: 500;">
                © <?= date('Y') ?> ProjectGest · Framework MVC en PHP
            </small>
        </div>
    </footer>

</body>


</html>
