<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProfileForm $model */
/** @var app\models\User $user */

$this->title = 'Редактирование профиля';
$this->params['breadcrumbs'][] = ['label' => 'Личный кабинет', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="profile-update">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1 class="card-title"><?= Html::encode($this->title) ?></h1>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

                    <div class="row">
                        <div class="col-md-4 text-center">
                            <?= Html::img($user->getAvatarUrl(), [
                                'id' => 'avatar-preview',
                                'class' => 'rounded-circle mb-3',
                                'style' => 'width: 200px; height: 200px; object-fit: cover;',
                                'alt' => 'Текущий аватар'
                            ]) ?>
                            
                            <?= $form->field($model, 'avatarFile')->fileInput([
                                'id' => 'avatar-input',
                                'accept' => 'image/*'
                            ])->label('Загрузить новый аватар') ?>
                        </div>
                        <div class="col-md-8">
                            <?= $form->field($model, 'username')->textInput() ?>
                            
                            <?= $form->field($model, 'email')->textInput(['type' => 'email']) ?>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <?= Html::submitButton('Сохранить изменения', ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Превью аватара перед загрузкой
document.getElementById('avatar-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>