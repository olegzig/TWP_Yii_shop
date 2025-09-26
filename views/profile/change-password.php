<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProfileForm $model */

$this->title = 'Смена пароля';
$this->params['breadcrumbs'][] = ['label' => 'Личный кабинет', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="profile-change-password">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h1 class="card-title"><?= Html::encode($this->title) ?></h1>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'currentPassword')->passwordInput() ?>
                    
                    <?= $form->field($model, 'newPassword')->passwordInput() ?>
                    
                    <?= $form->field($model, 'confirmPassword')->passwordInput() ?>

                    <div class="form-group">
                        <?= Html::submitButton('Сменить пароль', ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>