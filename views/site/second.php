<?php

use app\models\Placement;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\PlacementSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Размещение';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="placement-index">

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'title2',
            'family',
            'room2',
            'count_animal',
        ],
    ]) ?>

    <?php Pjax::end(); ?>

    <?= Html::a('Экспорт', 'export-second', ['class' => 'btn btn-primary m-2 p-2']) ?>

</div>