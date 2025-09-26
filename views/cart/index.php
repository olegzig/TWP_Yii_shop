<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Cart[] $cartItems */
/** @var float $total */

$this->title = 'Корзина';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="cart-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info">
            <h4>Корзина пуста</h4>
            <p>Добавьте товары из каталога чтобы продолжить покупки.</p>
            <?= Html::a('Перейти к товарам', ['/site/index'], ['class' => 'btn btn-primary']) ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <?php foreach ($cartItems as $item): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <?= Html::img($item->product->getImageUrl(), [
                                        'class' => 'img-fluid rounded',
                                        'style' => 'max-height: 80px;',
                                        'alt' => $item->product->name
                                    ]) ?>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title"><?= Html::encode($item->product->name) ?></h5>
                                    <p class="text-muted"><?= number_format($item->product->price, 2) ?> BYN/шт</p>
                                </div>
                                <div class="col-md-3">
                                    <?php $form = ActiveForm::begin([
                                        'action' => ['/cart/update-quantity'],
                                        'options' => ['class' => 'quantity-form']
                                    ]); ?>
                                    
                                    <?= Html::hiddenInput('id', $item->id) ?>
                                    
                                    <div class="input-group">
                                        <?= Html::input('number', 'quantity', $item->quantity, [
                                            'class' => 'form-control',
                                            'min' => 1,
                                            'max' => $item->product->stock,
                                            'onchange' => 'this.form.submit()'
                                        ]) ?>
                                        <span class="input-group-text">шт</span>
                                    </div>
                                    
                                    <?php ActiveForm::end(); ?>
                                </div>
                                <div class="col-md-2 text-center">
                                    <strong><?= number_format($item->getTotalPrice(), 2) ?> BYN</strong>
                                </div>
                                <div class="col-md-1 text-end">
                                    <?= Html::a(
                                        '<i class="bi bi-trash"></i>',
                                        ['/cart/remove', 'id' => $item->id],
                                        [
                                            'class' => 'btn btn-outline-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Удалить товар из корзины?',
                                                'method' => 'post',
                                            ]
                                        ]
                                    ) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-end mb-3">
                    <?= Html::a('Очистить корзину', ['/cart/clear'], [
                        'class' => 'btn btn-outline-danger',
                        'data' => [
                            'confirm' => 'Очистить всю корзину?',
                            'method' => 'post',
                        ]
                    ]) ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Итого</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Товары:</span>
                            <span><?= number_format($total, 2) ?> BYN</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Доставка:</span>
                            <span>Бесплатно</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Общая сумма:</strong>
                            <strong class="h5 text-primary"><?= number_format($total, 2) ?> BYN</strong>
                        </div>
                        
                        <?= Html::a('Оформить заказ', ['#'], [
                            'class' => 'btn btn-primary w-100',
                            'onclick' => 'alert("Функционал оформления заказа в разработке")'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Обновление количества через AJAX
document.querySelectorAll('.quantity-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('/cart/update-quantity', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload(); // Просто перезагружаем страницу для обновления сумм
            }
        });
    });
});
</script>