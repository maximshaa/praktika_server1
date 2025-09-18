<style>
    .login-container {
        max-width: 450px;
        margin: 80px auto;
        padding: 0 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .login-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 25px 80px rgba(0,0,0,0.15);
        padding: 50px 40px;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(15px);
        text-align: center;
    }

    .login-header {
        margin-bottom: 40px;
    }

    .login-header h2 {
        color: #2d3748;
        font-size: 2.2rem;
        font-weight: 700;
        margin: 0 0 10px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .login-subtitle {
        color: #718096;
        font-size: 1rem;
        font-weight: 500;
    }

    .alert {
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 30px;
        font-weight: 600;
        border: 2px solid transparent;
        text-align: center;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
    }

    .alert-success {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
    }

    .login-form {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .form-group {
        text-align: left;
    }

    .form-group label {
        display: block;
        margin-bottom: 12px;
        font-weight: 600;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 18px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
        font-weight: 500;
    }

    .form-input:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-2px);
    }

    .form-input::placeholder {
        color: #a0aec0;
        font-weight: 400;
    }

    .login-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 18px 30px;
        border: none;
        border-radius: 16px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 10px;
    }

    .login-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.35);
    }

    .welcome-message {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 25px;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .login-footer {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid #e2e8f0;
        color: #718096;
        font-size: 14px;
    }

    @media (max-width: 480px) {
        .login-container {
            margin: 40px auto;
            padding: 0 15px;
        }

        .login-card {
            padding: 40px 25px;
        }

        .login-header h2 {
            font-size: 1.8rem;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>Авторизация</h2>
            <p class="login-subtitle">Введите ваши учетные данные</p>
        </div>

        <?php if ($message ?? false): ?>
            <div class="alert alert-danger">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <?php if (app()->auth->user()->name ?? false): ?>
            <div class="welcome-message">
                Добро пожаловать, <?= app()->auth->user()->name ?>
            </div>
        <?php endif; ?>

        <?php if (!app()->auth::check()): ?>
            <form method="post" class="login-form">
                <div class="form-group">
                    <label>Логин</label>
                    <input type="text" name="login" class="form-input"
                           placeholder="Введите ваш логин" required>
                </div>

                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" class="form-input"
                           placeholder="Введите ваш пароль" required>
                </div>

                <button type="submit" class="login-btn">
                    Войти в систему
                </button>
            </form>
        <?php endif; ?>

        <div class="login-footer">
            Учебный портал деканата &copy; <?= date('Y') ?>
        </div>
    </div>
</div>