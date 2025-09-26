<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var app\models\Product $model */
?>

<div class="card h-100 product-card">
    <div class="card-img-top-container" style="height: 200px; overflow: hidden;">
        <?= Html::img($model->getImageUrl(), [
            'class' => 'card-img-top',
            'style' => 'height: 100%; object-fit: cover;',
            'alt' => $model->name
        ]) ?>
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?= Html::encode($model->name) ?></h5>
        <p class="card-text flex-grow-1"><?= Html::encode(mb_substr($model->description, 0, 100)) ?>...</p>

        <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="h5 text-primary"><?= number_format($model->price, 2) ?> BYN</span>
                <span class="badge bg-<?= $model->isAvailable() ? 'success' : 'danger' ?>">
                    <?= $model->isAvailable() ? "В наличии ($model->stock)" : 'Нет в наличии' ?>
                </span>
            </div>

            <?php if (!Yii::$app->user->isGuest && $model->isAvailable()): ?>
                <form action="<?= \yii\helpers\Url::to(['/cart/add']) ?>" method="post" class="add-to-cart-form">
                    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
                        value="<?= Yii::$app->request->csrfToken ?>">
                    <input type="hidden" name="productId" value="<?= $model->id ?>">

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-cart-plus"></i> В корзину
                    </button>
                </form>
            <?php elseif (Yii::$app->user->isGuest): ?>
                <?= \yii\bootstrap5\Html::a('Войти для покупок', ['/site/login'], ['class' => 'btn btn-outline-primary w-100']) ?>
            <?php else: ?>
                <?= \yii\bootstrap5\Html::button('Нет в наличии', ['class' => 'btn btn-secondary w-100', 'disabled' => true]) ?>
            <?php endif; ?>
        </div>
    </div>
</div>