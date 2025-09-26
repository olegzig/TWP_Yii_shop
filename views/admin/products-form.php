<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->isNewRecord ? 'Добавить товар' : 'Редактировать товар';
$this->params['breadcrumbs'][] = ['label' => 'Товары', 'url' => ['products']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-product-form">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

                    <div class="row">
                        <div class="col-md-8">
                            <?= $form->field($model, 'name')->textInput() ?>
                            
                            <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
                            
                            <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                            
                            <?= $form->field($model, 'stock')->textInput(['type' => 'number']) ?>
                            
                            <?= $form->field($model, 'status')->dropDownList([
                                1 => 'Активен',
                                0 => 'Неактивен'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-4">
                            <?php if ($model->image): ?>
                                <?= Html::img($model->getImageUrl(), [
                                    'class' => 'img-fluid mb-2',
                                    'style' => 'max-height: 200px;'
                                ]) ?>
                            <?php endif; ?>
                            
                            <?= $form->field($model, 'imageFile')->fileInput() ?>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                        <?= Html::a('Отмена', ['products'], ['class' => 'btn btn-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>