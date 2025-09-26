<?php

/** @var yii\web\View $this */

$this->title = 'О магазине';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-about">
    <h1><?= yii\bootstrap5\Html::encode($this->title) ?></h1>
    <p>Это простой интернет-магазин на Yii2.</p>
</div>