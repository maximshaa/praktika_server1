<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Деканат | Учебный портал</title>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
            --success-gradient: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            --danger-gradient: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            --light-bg: #f7fafc;
            --dark-text: #2d3748;
            --light-text: #ffffff;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: var(--primary-gradient);
            color: var(--light-text);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--light-text);
            text-decoration: none;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .user-greeting {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            padding: 10px 16px;
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .user-greeting::before {
            content: "👤";
            font-size: 1.2rem;
        }

        main {
            flex: 1;
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            width: 100%;
        }

        footer {
            background: var(--secondary-gradient);
            color: var(--light-text);
            text-align: center;
            padding: 2rem 0;
            margin-top: auto;
        }

        footer p {
            font-weight: 500;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
                gap: 0.8rem;
            }

            .nav-links a {
                text-align: center;
                padding: 1rem;
            }

            .user-greeting {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<header>
    <nav>
        <div class="nav-links">
            <?php if (!app()->auth::check()): ?>
                <a href="<?= app()->route->getUrl('/login') ?>">Вход</a>
            <?php else: ?>
                <span class="user-greeting"><?= app()->auth::user()->name ?></span>
                <a href="<?= app()->route->getUrl('/logout') ?>" class="logout-btn">Выход</a>
                <a href="<?= app()->route->getUrl('/staff') ?>" >Главная</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main>
    <?= $content ?? '' ?>
</main>

<footer>
    <p>Учебный портал деканата &copy; <?= date('Y') ?></p>
</footer>
</body>
</html>