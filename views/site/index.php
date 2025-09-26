<?php

use yii\bootstrap5\Html;
use yii\widgets\ListView;
use yii\bootstrap5\LinkPager;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Главная - Магазин';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-index">
    <h1 class="text-center mb-4">Наши товары</h1>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_product',
        'layout' => "<div class='row'>{items}</div>\n<div class='mt-4'>{pager}</div>",
        'itemOptions' => ['class' => 'col-lg-3 col-md-4 col-sm-6 mb-4'],
        'pager' => [
            'class' => LinkPager::class,
            'options' => ['class' => 'pagination justify-content-center'],
        ],
    ]) ?>
</div>