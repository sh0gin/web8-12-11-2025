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
        Семейство: <?= $model->family ?>
    </div>
    <div>
        Требуется еды в день: <?= $model->food_per_day  ?>
    </div>
    <div>
        Континент обитания: <?= $model->consituent ?>
    </div>

    <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>

</div>