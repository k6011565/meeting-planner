<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Редактировать вопрос';
?>
    <h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model, 'question_text')->textarea(['rows' => 5]) ?>
<?= $form->field($model, 'category_id')->dropDownList(ArrayHelper::map($categories, 'id', 'name'), ['prompt' => 'Выберите категорию']) ?>
<?= $form->field($model, 'meeting_date')->input('date', ['min' => date('Y-m-d'), 'value' => $model->meeting_date ?: date('Y-m-d')])->label('Дата планёрки') ?>

    <div class="form-group">
        <?= Html::submitButton('Обновить', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
<?php ActiveForm::end(); ?>