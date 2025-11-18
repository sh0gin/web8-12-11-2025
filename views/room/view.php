<?php

use app\models\IsHeating;
use app\models\IsWater;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Room $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Помещения', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="room-view">

    <h1><?= Html::encode($this->title) ?></h1>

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
            'title',
            'number',
            [
                'attribute' => 'Водоём',
                'value' => IsWater::getTitle($model->isWater),
            ],
            [
                'attribute' => 'Отопление',
                'value' => IsHeating::getTitle($model->isHeating),
            ],
        ],
    ]) ?>

</div>