<?php

use app\models\IsHeating;
use app\models\IsWater;
use yii\helpers\Html;

?>
<div class="border p-3 m-2">
    <div>
        Количество животных: <?= $model->count_animal ?>
    </div>
    <div>
        Название животного: <?= $model->typeAnimal->title ?>
    </div>
    <div>
        Семейство животного: <?= $model->typeAnimal->family ?>
    </div>
    <div>
        Требуется еды в день: <?= $model->typeAnimal->food_per_day  ?>
    </div>
    <div>
        Континент обитания: <?= $model->typeAnimal->consituent ?>
    </div>
    <div>
        Название помещения: <?= $model->room->title ?>
    </div>
    <div>
        Номер помещения: <?= $model->room->number ?>
    </div>
    <div>
        Водоём: <?= IsWater::getTitle($model->room->isWater) ?>
    </div>
    <div>
        Отопление: <?= IsHeating::getTitle($model->room->isHeating) ?>
    </div>


    <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>

</div>