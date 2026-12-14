<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Регистрация';
?>

<div class="site-signup">
    <div class="auth-card">
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Создайте аккаунт, чтобы добавлять вопросы к планёрке.</p>

        <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

        <?= $form->field($model, 'name')->textInput(['autofocus' => true, 'placeholder' => 'Ваше имя']) ?>

        <?= $form->field($model, 'email')->textInput(['placeholder' => 'Например, ivan@test.ru']) ?>

        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Пароль (минимум 6 символов)']) ?>

        <div class="form-group">
            <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-success', 'name' => 'signup-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="auth-footer">
            Уже есть аккаунт? <?= Html::a('Войти', ['login']) ?>
            <div class="auth-footer" style="margin-top: 15px; font-size: 0.85rem; color: #6c757d;">
                Новые пользователи получают роль «Сотрудник».<br>
                Роль «Администратор» назначается только другим администратором или через базу данных.
            </div>
        </div>
    </div>
</div>