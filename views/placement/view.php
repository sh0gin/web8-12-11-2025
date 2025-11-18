<?php

use app\models\IsHeating;
use app\models\IsWater;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Placement $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Размещение', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="placement-view">


    <p>
        <?= Html::a('Обновить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'count_animal',
            [
                'attribute' => "Название животного",
                'value' =>$model->typeAnimal->title,
            ],
            [
                'attribute' => "Семейство животного",
                'value' => $model->typeAnimal->family,
            ],
            [
                'attribute' => "Требуется еды в день",
                'value' => $model->typeAnimal->food_per_day,
            ],
            [
                'attribute' => "Континент обитания",
                'value' =>$model->typeAnimal->consituent,
            ],
            [
                'attribute' => "Название помещения",
                'value' => $model->room->title,
            ],
            [
                'attribute' => "Номер помещения",
                'value' => $model->room->number,
            ],
            [
                'attribute' => "Водоём",
                'value' => IsWater::getTitle($model->room->isWater),
            ],
            [
                'attribute' => "Отоплени",
                'value' => IsHeating::getTitle($model->room->isHeating),
            ],
        ],
    ]) ?>

</div>
