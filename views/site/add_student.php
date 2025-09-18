<style>
    .staff-container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 30px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
    }

    .page-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin: 0;
    }

    .section {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        padding: 40px;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .form-control:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background: white;
    }

    .btn {
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-right: 15px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
    }

    .btn:not(.btn-primary) {
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
        color: white;
    }

    .btn:not(.btn-primary):hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(113, 128, 150, 0.3);
    }

    .alert {
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-weight: 600;
        border: 2px solid transparent;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
    }

    .alert-success {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
    }

    @media (max-width: 768px) {
        .staff-container {
            padding: 15px;
        }

        .form-row {
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            width: 100%;
            margin-bottom: 10px;
            margin-right: 0;
        }
    }
</style>

<div class="staff-container">
    <div class="page-header">
        <h1 class="page-title">Добавление нового студента</h1>
    </div>

    <div class="section">
        <!-- Сообщения об ошибках -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Сообщения об успехе -->
        <?php if (!empty($_GET['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <!-- Форма добавления студента -->
        <form method="post">
            <input type="hidden" name="create" value="1">

            <div class="form-row">
                <div class="form-group">
                    <label>Фамилия</label>
                    <input type="text" name="surname" class="form-control" required
                           value="<?= htmlspecialchars($request->surname ?? '') ?>"
                           placeholder="Иванов">
                </div>

                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($request->name ?? '') ?>"
                           placeholder="Иван">
                </div>

                <div class="form-group">
                    <label>Отчество</label>
                    <input type="text" name="patronym" class="form-control"
                           value="<?= htmlspecialchars($request->patronym ?? '') ?>"
                           placeholder="Иванович">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Адрес</label>
                    <input type="text" name="address" class="form-control" required
                           value="<?= htmlspecialchars($request->address ?? '') ?>"
                           placeholder="г. Москва, ул. Примерная, д. 1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Дата рождения</label>
                    <input type="date" name="date_birth" class="form-control" required
                           value="<?= htmlspecialchars($request->date_birth ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Пол</label>
                    <select name="id_gender" class="form-control" required>
                        <option value="">Выберите пол</option>
                        <?php foreach ($genders as $gender): ?>
                            <option value="<?= $gender->id_gender ?>"
                                <?= ($request->id_gender ?? '') == $gender->id_gender ? 'selected' : '' ?>>
                                <?= htmlspecialchars($gender->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Группа</label>
                    <select name="id_group" class="form-control" required>
                        <option value="">Выберите группу</option>
                        <?php foreach ($groups as $group): ?>
                            <option value="<?= $group->id_group ?>"
                                <?= ($request->id_group ?? '') == $group->id_group ? 'selected' : '' ?>>
                                <?= htmlspecialchars($group->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Добавить студента</button>
                <a href="/practos_back_1/staff" class="btn">Отмена</a>
            </div>
        </form>
    </div>
</div>