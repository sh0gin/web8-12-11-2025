<?php

use app\models\Room;
use app\models\TypeAnimal;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Placement $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="placement-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'count_animal')->textInput() ?>

    <?= $form->field($model, 'type_animal_id')->dropDownList(TypeAnimal::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выберите из предложенных']) ?>

    <?= $form->field($model, 'room_id')->dropDownList(Room::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выберите из предложенных']) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
