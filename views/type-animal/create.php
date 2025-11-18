<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TypeAnimal $model */

$this->title = 'Создать новый вид животно';
$this->params['breadcrumbs'][] = ['label' => 'Виды животных', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="type-animal-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
