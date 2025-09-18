<style>
    .container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        padding: 40px;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
    }

    .card-header h4 {
        color: #2d3748;
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
        color: white;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(113, 128, 150, 0.3);
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 220px;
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

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 30px;
        font-size: 16px;
        margin-top: 10px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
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

    .mt-3 {
        margin-top: 1rem;
    }

    .mt-4 {
        margin-top: 1.5rem;
    }

    .mt-5 {
        margin-top: 3rem;
    }

    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }

        .form-row {
            flex-direction: column;
            gap: 15px;
        }

        .card-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
</style>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Прикрепить дисциплину к группе</h4>
            <a href="/practos_back_1/staff" class="btn btn-secondary">Назад</a>
        </div>

        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="attachToGroup" value="1">

                <div class="form-row">
                    <div class="form-group">
                        <label>Группа</label>
                        <select name="id_group" class="form-control" required>
                            <option value="">Выберите группу</option>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?= $group->id_group ?>">
                                    <?= htmlspecialchars($group->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Дисциплина</label>
                        <select name="id_discipline" class="form-control" required>
                            <option value="">Выберите дисциплину</option>
                            <?php foreach ($disciplines as $discipline): ?>
                                <option value="<?= $discipline->id_discipline ?>">
                                    <?= htmlspecialchars($discipline->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Курс</label>
                        <input type="number" name="course" min="1" max="4" class="form-control" required
                               placeholder="1-4">
                    </div>

                    <div class="form-group">
                        <label>Семестр</label>
                        <input type="number" name="semester" min="1" max="2" class="form-control" required
                               placeholder="1-2">
                    </div>

                    <div class="form-group">
                        <label>Часы</label>
                        <input type="number" name="hours" min="1" class="form-control" required
                               placeholder="Количество часов">
                    </div>

                    <div class="form-group">
                        <label>Тип контроля</label>
                        <select name="id_control_type" class="form-control" required>
                            <option value="">Выберите тип</option>
                            <?php foreach ($controlTypes as $type): ?>
                                <option value="<?= $type->id_control_type ?>">
                                    <?= htmlspecialchars($type->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Прикрепить дисциплину</button>
            </form>
        </div>
    </div>
</div>