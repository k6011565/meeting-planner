<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Вход';
?>

<div class="site-login">
    <div class="auth-card">
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Пожалуйста, введите свои данные для входа.</p>

        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

        <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'Введите ваш email']) ?>

        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Введите пароль']) ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'template' => "<div class=\"checkbox\">{input} {label}</div>\n{error}"
        ]) ?>

        <div class="form-group">
            <?= Html::submitButton('Войти', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="auth-footer">
            Нет аккаунта? <?= Html::a('Зарегистрироваться', ['signup']) ?>
        </div>
    </div>
</div>