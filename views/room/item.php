<?php

use app\models\IsHeating;
use app\models\IsWater;
use yii\helpers\Html;

?>
<div class="border p-3 m-2">
    <div>
        Название: <?= $model->title ?>
    </div>
    <div>
        Номер: <?= $model->number ?>
    </div>
    <div>
        Водоём: <?= IsWater::getTitle($model->isWater) ?>
    </div>
    <div>
        Отопление: <?= IsHeating::getTitle($model->isHeating) ?>
    </div>

    <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>

</div>