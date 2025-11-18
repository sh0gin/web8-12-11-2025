<?php

use app\models\IsHeating;
use app\models\IsWater;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Room $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="room-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'number')->textInput() ?>

    <?= $form->field($model, 'isWater')->dropDownList(IsWater::find()->select('title')->indexby('id')->column(), ['prompt' => 'Выберите из предложенных']) ?>

    <?= $form->field($model, 'isHeating')->dropDownList(IsHeating::find()->select('title')->indexby('id')->column(), ['prompt' => 'Выберите из предложенных']) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
