<style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .admin-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 30px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        color: white;
    }

    .admin-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 30px;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
    }

    .card h2 {
        color: #2d3748;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 500;
        color: #4a5568;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background: white;
    }

    .error {
        color: #e53e3e;
        font-size: 14px;
        margin-top: 8px;
        display: block;
        font-weight: 500;
    }

    .btn {
        padding: 15px 30px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        border: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .alert {
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-weight: 500;
        border: 2px solid transparent;
    }

    .alert-success {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
    }

    .user-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
    }

    .user-table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .user-table td {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        background: white;
    }

    .user-table tr:hover td {
        background: #f7fafc;
        transform: scale(1.02);
        transition: all 0.2s ease;
    }

    .search-container {
        background: linear-gradient(135deg, #edf2f7 0%, #e2e8f0 100%);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
    }

    .search-form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
    }

    .search-input-group {
        flex: 1;
    }

    .search-input {
        width: 100%;
        padding: 15px;
        border: 2px solid #cbd5e0;
        border-radius: 12px;
        font-size: 16px;
        background: white;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .search-btn {
        padding: 15px 25px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .reset-btn {
        padding: 15px 25px;
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
        color: white;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .reset-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(113, 128, 150, 0.3);
    }
</style>

<div class="admin-container">
    <div class="admin-header">
        <h1>Панель администратора</h1>
    </div>

    <!-- Сообщения -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Форма добавления пользователя -->
    <div class="card">
        <h2>Добавить нового пользователя</h2>
        <form method="post">
            <input type="hidden" name="createUser" value="1">

            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required placeholder="Введите логин"
                       value="<?= isset($old['login']) ? htmlspecialchars($old['login']) : '' ?>">
                <?php if (isset($errors['login'])): ?>
                    <span class="error"><?= is_array($errors['login']) ? implode(', ', $errors['login']) : htmlspecialchars($errors['login']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required placeholder="Введите пароль">
                <?php if (isset($errors['password'])): ?>
                    <span class="error"><?= is_array($errors['password']) ? implode(', ', $errors['password']) : htmlspecialchars($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Роль</label>
                <select name="id_role" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= $role->id_role ?>"
                            <?= (isset($old['id_role']) && $old['id_role'] == $role->id_role) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($role->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['id_role'])): ?>
                    <span class="error"><?= is_array($errors['id_role']) ? implode(', ', $errors['id_role']) : htmlspecialchars($errors['id_role']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Добавить пользователя</button>
        </form>
    </div>

    <!-- Поиск -->
    <div class="search-container">
        <form method="get" class="search-form">
            <input type="hidden" name="search" value="1">
            <div class="search-input-group">
                <label>Поиск пользователей</label>
                <input type="text" name="search" class="search-input"
                       placeholder="Введите логин пользователя или его роль..."
                       value="<?= htmlspecialchars($searchQuery ?? '') ?>">
            </div>
            <button type="submit" class="search-btn">Найти</button>
            <?php if (!empty($searchQuery)): ?>
                <a href="/practos_back_1/admin" class="reset-btn">Сбросить</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Таблица пользователей -->
    <div class="card">
        <h2>Список пользователей</h2>
        <table class="user-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Логин</th>
                <th>Роль</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user->id_user ?></td>
                    <td><?= $user->login ?></td> 
                    <td>
                        <?php
                        if($user->id_role == 1):
                            echo 'админ';
                        else:
                            echo 'пользователь';
                        endif;
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>