<?php

use yii\bootstrap5\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Управление товарами';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-products">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Добавить товар', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'image',
                'format' => 'html',
                'value' => function ($model) {
                        return Html::img($model->getImageUrl(), [
                            'style' => 'width: 50px; height: 50px; object-fit: cover;'
                        ]);
                    },
                'contentOptions' => ['style' => 'width: 70px;']
            ],

            'name',
            [
                'attribute' => 'price',
                'value' => function ($model) {
                        return $model->getFormattedPrice();
                    }
            ],

            [
                'attribute' => 'stock',
                'contentOptions' => ['class' => 'text-center']
            ],

            [
                'attribute' => 'status',
                'value' => function ($model) {
                        return $model->status ? 'Активен' : 'Неактивен';
                    }
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {delete}',
                'buttons' => [
                    'update' => function ($url, $model) {
                            return Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']);
                        },
                    'delete' => function ($url, $model) {
                            return Html::a('Удалить', ['delete', 'id' => $model->id], [
                                'class' => 'btn btn-sm btn-danger',
                                'data' => [
                                    'confirm' => 'Удалить этот товар?',
                                    'method' => 'post',
                                ]
                            ]);
                        },
                ],
                'contentOptions' => ['style' => 'width: 200px;']
            ],
        ],
    ]); ?>
</div>