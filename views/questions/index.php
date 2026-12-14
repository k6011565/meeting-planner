<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Question;
use app\models\Category;
use app\models\User;

/* @var $this yii\web\View */
/* @var $questions app\models\Question[] */
/* @var $categories app\models\Category[] */
/* @var $users app\models\User[] */
/* @var $selectedCategoryId int|null */
/* @var $selectedUserId int|null */
/* @var $selectedMeetingDate string|null */

$this->title = 'Вопросы к планёрке';
$model = new Question();
$model->meeting_date = date('Y-m-d');
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <h1 class="mb-0" style="font-weight: 700; color: #1d3557;"><?= Html::encode($this->title) ?></h1>
    <a href="#add-form" class="btn btn-primary w-100 w-md-auto" style="border-radius: 8px; padding: 10px 20px; white-space: nowrap;">+ Добавить вопрос</a>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['index']]); ?>
        <div class="row g-2">
            <div class="col-12 col-md-3">
                <label for="filter-category" class="text-muted small mb-1">Категория</label>
                <?= Html::dropDownList('category_id', $selectedCategoryId, ArrayHelper::map($categories, 'id', 'name'), [
                    'id' => 'filter-category',
                    'prompt' => 'Все категории',
                    'class' => 'form-control',
                    'onchange' => 'this.form.submit()'
                ]) ?>
            </div>

            <div class="col-12 col-md-3">
                <label for="filter-user" class="text-muted small mb-1">Автор</label>
                <?= Html::dropDownList('user_id', $selectedUserId, ArrayHelper::map($users, 'id', 'name'), [
                    'id' => 'filter-user',
                    'prompt' => 'Все авторы',
                    'class' => 'form-control',
                    'onchange' => 'this.form.submit()'
                ]) ?>
            </div>

            <div class="col-12 col-md-3">
                <label for="filter-date" class="text-muted small mb-1">Дата планёрки</label>
                <?= Html::input('date', 'meeting_date', $selectedMeetingDate, [
                    'id' => 'filter-date',
                    'class' => 'form-control',
                    'onchange' => 'this.form.submit()'
                ]) ?>
            </div>

            <div class="col-12 col-md-3 d-flex align-items-end">
                <?= Html::a('Сбросить фильтры', ['index'], ['class' => 'btn btn-outline-secondary w-100', 'style' => 'height: 42px; display: flex; align-items: center; justify-content: center;']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>

<div class="list-group mb-5">
    <?php if (empty($questions)): ?>
        <div class="alert alert-info text-center" style="border-radius: 10px;">Вопросов по выбранным фильтрам не найдено.</div>
    <?php endif; ?>

    <?php foreach ($questions as $index => $question): ?>
        <div class="list-group-item mb-3 shadow-sm rounded border">
            <div class="d-flex w-100 justify-content-between">
                <h5 class="mb-2" style="font-weight: 600; color: #1d3557;"><?= ($index + 1) . '. ' . Html::encode($question->question_text) ?></h5>
            </div>

            <p class="mb-2 text-muted small">
                <?= Html::encode($question->user->name) ?> • <?= Html::encode($question->category->name) ?>
                <?php if ($question->meeting_date): ?>
                    • <strong>Планёрка: <?= Yii::$app->formatter->asDate($question->meeting_date, 'php:d.m.Y') ?></strong>
                <?php endif; ?>
            </p>

            <div class="mt-2 d-flex gap-2 flex-wrap">
                <?php if (Yii::$app->user->identity->role === 'admin' || $question->user_id === Yii::$app->user->id): ?>
                    <?= Html::a('Редактировать', ['update', 'id' => $question->id], ['class' => 'btn btn-sm btn-light border']) ?>
                    <?= Html::a('Удалить', ['delete', 'id' => $question->id], [
                        'class' => 'btn btn-sm btn-light border text-danger',
                        'data' => [
                            'confirm' => 'Вы уверены, что хотите удалить этот вопрос?',
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card mb-5 shadow-sm bg-light" id="add-form" style="border: 1px solid #d0dbe8;">
    <div class="card-body">
        <h5 class="card-title" style="font-weight: 700; color: #1d3557; margin-bottom: 20px;">Добавить вопрос</h5>
        <?php $form = ActiveForm::begin(['action' => ['create'], 'method' => 'post']); ?>

        <?= $form->field($model, 'question_text')->textarea(['rows' => 3, 'placeholder' => 'Введите текст вопроса...'])->label('Вопрос') ?>

        <div class="row g-2">
            <div class="col-12 col-md-6">
                <?= $form->field($model, 'category_id')->dropDownList(
                    ArrayHelper::map($categories, 'id', 'name'),
                    ['prompt' => 'Выберите категорию']
                )->label('Категория') ?>
            </div>
            <div class="col-12 col-md-6">
                <?= $form->field($model, 'meeting_date')->input('date', ['min' => date('Y-m-d'), 'value' => $model->meeting_date ?: date('Y-m-d')])->label('Дата планёрки') ?>
            </div>
        </div>

        <div class="form-group mt-3">
            <?= Html::submitButton('Добавить в повестку', ['class' => 'btn btn-primary w-100 w-md-auto']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>