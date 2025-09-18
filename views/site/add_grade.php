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
        gap: 25px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 250px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-2px);
    }

    .form-control option {
        padding: 12px;
        font-weight: 500;
    }

    .btn {
        padding: 16px 32px;
        border-radius: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-right: 20px;
        font-size: 15px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.35);
    }

    .btn:not(.btn-primary) {
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
        color: white;
    }

    .btn:not(.btn-primary):hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(113, 128, 150, 0.35);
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

    .grade-options {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .grade-option {
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8fafc;
        font-weight: 600;
    }

    .grade-option:hover {
        border-color: #667eea;
        background: white;
        transform: translateY(-2px);
    }

    .grade-option.selected {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
    }

    @media (max-width: 768px) {
        .staff-container {
            padding: 15px;
        }

        .form-row {
            flex-direction: column;
            gap: 20px;
        }

        .btn {
            width: 100%;
            margin-bottom: 15px;
            margin-right: 0;
        }

        .grade-options {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="staff-container">
    <div class="page-header">
        <h1 class="page-title">Добавление новой оценки</h1>
    </div>

    <div class="section">
        <!-- Сообщения об ошибках -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Сообщения об успехе -->
        <?php if (!empty($_GET['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <!-- Форма добавления оценки -->
        <form method="post">
            <input type="hidden" name="create" value="1">

            <div class="form-row">
                <div class="form-group">
                    <label>Студент</label>
                    <select class="form-control" name="id_student" required>
                        <option value="">Выберите студента</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student->id_student ?>">
                                <?= htmlspecialchars($student->surname . ' ' . $student->name) ?>
                                (Группа: <?= htmlspecialchars($student->student_groups->name ?? 'Не указана') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Дисциплина</label>
                    <select class="form-control" name="id_discipline" required>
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
                    <label>Оценка</label>
                    <select class="form-control" name="grade" required>
                        <option value="">Выберите оценку</option>
                        <option value="5">5 (Отлично)</option>
                        <option value="4">4 (Хорошо)</option>
                        <option value="3">3 (Удовлетворительно)</option>
                        <option value="2">2 (Неудовлетворительно)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Дата оценки</label>
                    <input type="date" class="form-control" name="date"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Добавить оценку</button>
                <a href="/practos_back_1/staff" class="btn">Отмена</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gradeSelect = document.querySelector('select[name="grade"]');
        const gradeOptions = document.querySelectorAll('select[name="grade"] option');

        gradeSelect.addEventListener('change', function() {
            gradeOptions.forEach(option => {
                option.style.fontWeight = 'normal';
            });

            if (this.value) {
                const selectedOption = this.options[this.selectedIndex];
                selectedOption.style.fontWeight = '600';
            }
        });
    });
</script>