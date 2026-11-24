<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — Zapatillas</title>

    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/store-auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="/js/store-auth.js" defer></script>
</head>
<body>

    <div class="auth-top-bar">
        <i class="fa-solid fa-shield-halved"></i> Acceso seguro a tu cuenta de Zapatillas
    </div>

    <main class="auth-page">
        <div class="auth-card">

            <!-- Logo de la tienda y título -->
            <div class="auth-brand">
                <a href="{{ route('home') }}" class="auth-logo">
                    <span class="auth-logo-mark"><i class="fa-solid fa-shoe-prints"></i></span>
                    <span>ZAPATILLAS</span>
                    <span class="auth-logo-dot" aria-hidden="true"></span>
                </a>

                <h1 class="auth-title">Inicia sesión en tu cuenta</h1>
                <p class="auth-subtitle">Ingresa tu correo electrónico y contraseña para continuar.</p>
            </div>

            <!-- Estado de sesión (ej. enlace de recuperación enviado) -->
            <?php if (session('status')): ?>
                <div class="auth-status">{{ session('status') }}</div>
            <?php endif; ?>

            <!-- Formulario de inicio de sesión (Fortify) -->
            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <!-- Correo electrónico -->
                <div class="auth-field">
                    <label for="email" class="auth-label">Correo electrónico</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        class="auth-input {{ $errors->has('email') ? 'auth-input-error' : '' }}"
                        placeholder="tucorreo@ejemplo.com"
                        autocomplete="email"
                        required
                        autofocus
                    >
                    <?php if ($errors->has('email')): ?>
                        <div class="auth-error">{{ $errors->first('email') }}</div>
                    <?php endif; ?>
                </div>

                <!-- Contraseña con botón mostrar/ocultar y enlace de recuperación -->
                <div class="auth-field">
                    <div class="auth-label-row">
                        <label for="password" class="auth-label">Contraseña</label>
                        <?php if (\Illuminate\Support\Facades\Route::has('password.request')): ?>
                            <a href="{{ route('password.request') }}" class="auth-forgot-link">
                                ¿Olvidaste tu contraseña?
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="auth-password-wrap">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="auth-input {{ $errors->has('password') ? 'auth-input-error' : '' }}"
                            placeholder="Tu contraseña"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="auth-toggle-password"
                            data-target="password"
                            aria-label="Mostrar contraseña"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    <?php if ($errors->has('password')): ?>
                        <div class="auth-error">{{ $errors->first('password') }}</div>
                    <?php endif; ?>
                </div>

                <!-- Recordar sesión -->
                <label class="auth-remember">
                    <input type="checkbox" name="remember" value="1" <?php echo old('remember') ? 'checked' : ''; ?>>
                    <span>Recordar mi sesión</span>
                </label>

                <!-- Botón iniciar sesión -->
                <button type="submit" class="auth-submit-btn" data-test="login-button">
                    <span>Iniciar sesión</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <!-- Enlaces inferiores -->
            <div class="auth-footer">
                <?php if (\Illuminate\Support\Facades\Route::has('register')): ?>
                    <div>
                        <span>¿No tienes una cuenta?</span>
                        <a href="{{ route('register') }}" class="auth-register-link">Crear cuenta</a>
                    </div>
                <?php endif; ?>

                <a href="{{ route('tienda') }}" class="auth-back-link">
                    <i class="fa-solid fa-arrow-left"></i> Volver a la tienda
                </a>
            </div>

        </div>
    </main>

</body>
</html>
