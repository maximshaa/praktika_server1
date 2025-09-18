<style>
    .staff-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 40px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
    }

    .section {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 30px;
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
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

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
    }

    .table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table td {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        background: white;
    }

    .table tr:hover td {
        background: #f7fafc;
        transform: scale(1.02);
        transition: all 0.2s ease;
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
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

    .action-btns {
        display: flex;
        gap: 10px;
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 13px;
    }

    .text-center {
        text-align: center;
        color: #718096;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .staff-container {
            padding: 15px;
        }

        .form-row {
            flex-direction: column;
            gap: 15px;
        }

        .section-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .action-btns {
            justify-content: center;
        }

        .table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<div class="staff-container">
    <div class="page-header">
        <h1 class="page-title">Панель сотрудника деканата</h1>
    </div>

    <!-- Фильтры -->
    <div class="section">
        <form method="get">
            <input type="hidden" name="index" value="1">
            <div class="form-row">
                <div class="form-group">
                    <label>Группа</label>
                    <select name="group_id" class="form-control">
                        <option value="">Все группы</option>
                        <?php foreach ($groups as $group): ?>
                            <option value="<?= $group->id_group ?>" <?= ($selectedGroupId ?? null) == $group->id_group ? 'selected' : '' ?>>
                                <?= htmlspecialchars($group->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Дисциплина</label>
                    <select name="discipline_id" class="form-control">
                        <option value="">Все дисциплины</option>
                        <?php foreach ($disciplines as $discipline): ?>
                            <option value="<?= $discipline->id_discipline ?>"
                                <?= ($selectedDisciplineId ?? '') == $discipline->id_discipline ? 'selected' : '' ?>>
                                <?= htmlspecialchars($discipline->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Курс</label>
                    <select name="course" class="form-control">
                        <option value="">Все курсы</option>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <option value="<?= $i ?>" <?= ($selectedCourse ?? null) == $i ? 'selected' : '' ?>>
                                <?= $i ?> курс
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Семестр</label>
                    <select name="semester" class="form-control">
                        <option value="">Все семестры</option>
                        <?php for ($i = 1; $i <= 2; $i++): ?>
                            <option value="<?= $i ?>" <?= ($selectedSemester ?? null) == $i ? 'selected' : '' ?>>
                                <?= $i ?> семестр
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="margin-top: 25px;">Применить фильтры</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Дисциплины -->
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Дисциплины</h2>
            <div class="action-btns">
                <a href="/practos_back_1/disciplines/create" class="btn btn-primary">Добавить дисциплину</a>
                <a href="/practos_back_1/disciplines/attach" class="btn btn-primary">Прикрепить к группе</a>
            </div>
        </div>

        <table class="table">
            <thead>
            <tr>
                <th>Название</th>
                <th>Группа</th>
                <th>Курс</th>
                <th>Семестр</th>
                <th>Часы</th>
                <th>Тип контроля</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!empty($groupDisciplines)): ?>
                <?php foreach ($groupDisciplines as $gd): ?>
                    <tr>
                        <td><?= htmlspecialchars($gd->disciplines->name ?? '') ?></td>
                        <td><?= htmlspecialchars($gd->student_groups->name ?? '') ?></td>
                        <td><?= $gd->course ?></td>
                        <td><?= $gd->semester ?></td>
                        <td><?= $gd->hours ?></td>
                        <td><?= htmlspecialchars($gd->control_type->name ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">Нет данных о дисциплинах</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Группы -->
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Группы</h2>
            <a href="/practos_back_1/groups/create" class="btn btn-primary">Добавить группу</a>
        </div>

        <table class="table">
            <thead>
            <tr>
                <th>Название</th>
                <th>Кол-во студентов</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($groups as $group): ?>
                <tr>
                    <td><?= htmlspecialchars($group->name) ?></td>
                    <td><?= $group->students()->count() ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Студенты -->
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Студенты</h2>
            <a href="/practos_back_1/students/create" class="btn btn-primary">Добавить студента</a>
        </div>

        <table class="table">
            <thead>
            <tr>
                <th>ФИО</th>
                <th>Группа</th>
                <th>Пол</th>
                <th>Дата рождения</th>
                <th>Адрес проживания</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= htmlspecialchars($student->surname . ' ' . $student->name . ' ' . $student->patronym) ?></td>
                        <td><?= htmlspecialchars($student->student_groups->name ?? 'Не указана') ?></td>
                        <td><?= htmlspecialchars($student->gender->name ?? '') ?></td>
                        <td><?= date('d.m.Y', strtotime($student->date_birth)) ?></td>
                        <td><?= htmlspecialchars($student->address) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Нет данных о студентах</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Успеваемость -->
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Успеваемость</h2>
            <a href="/practos_back_1/grades/create" class="btn btn-primary">Добавить оценку</a>
        </div>

        <?php if (!empty($grades)): ?>
            <table class="table">
                <thead>
                <tr>
                    <th>Студент</th>
                    <th>Дисциплина</th>
                    <th>Оценка</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($grades as $grade): ?>
                    <tr>
                        <td><?= htmlspecialchars(($grade->students->surname ?? '') . ' ' . ($grade->students->name ?? '')) ?></td>
                        <td><?= htmlspecialchars($grade->disciplines->name ?? 'Дисциплина не указана') ?></td>
                        <td><?= $grade->grade ?? 'Нет оценки' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center">Нет данных для отображения. Примените фильтры для просмотра успеваемости.</p>
        <?php endif; ?>
    </div>
</div>