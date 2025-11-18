<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Placement $model */

$this->title = 'Создать размещение';
$this->params['breadcrumbs'][] = ['label' => 'Размещение', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="placement-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
