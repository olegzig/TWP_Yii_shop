<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var array $stats */

$this->title = 'Панель управления';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('На сайт', ['/site/index'], ['class' => 'btn btn-outline-primary']) ?>
    </div>

    <!-- Статистика -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?= $stats['productsCount'] ?></h4>
                            <p class="mb-0">Всего товаров</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box-seam fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?= $stats['activeProducts'] ?></h4>
                            <p class="mb-0">Активных товаров</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?= $stats['outOfStock'] ?></h4>
                            <p class="mb-0">Нет в наличии</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Быстрые действия</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <?= Html::a('<i class="bi bi-plus-circle"></i> Добавить товар', ['product-create'], [
                                'class' => 'btn btn-outline-primary w-100'
                            ]) ?>
                        </div>
                        <div class="col-md-3 mb-3">
                            <?= Html::a('<i class="bi bi-list-ul"></i> Управление товарами', ['products'], [
                                'class' => 'btn btn-outline-success w-100'
                            ]) ?>
                        </div>
                        <div class="col-md-3 mb-3">
                            <?= Html::a('<i class="bi bi-people"></i> Пользователи', ['#'], [
                                'class' => 'btn btn-outline-info w-100',
                                'onclick' => 'alert("Функционал управления пользователями в разработке")'
                            ]) ?>
                        </div>
                        <div class="col-md-3 mb-3">
                            <?= Html::a('<i class="bi bi-graph-up"></i> Статистика', ['#'], [
                                'class' => 'btn btn-outline-warning w-100',
                                'onclick' => 'alert("Функционал статистики в разработке")'
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>