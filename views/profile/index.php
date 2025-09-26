<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\User $user */

$this->title = 'Личный кабинет';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="profile-index">
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <?= Html::img($user->getAvatarUrl(), [
                        'class' => 'rounded-circle mb-3',
                        'style' => 'width: 150px; height: 150px; object-fit: cover;',
                        'alt' => 'Аватар'
                    ]) ?>
                    <h4><?= Html::encode($user->username) ?></h4>
                    <p class="text-muted"><?= Html::encode($user->email) ?></p>
                    <p>
                        <span class="badge bg-<?= $user->isAdmin() ? 'danger' : 'primary' ?>">
                            <?= $user->isAdmin() ? 'Администратор' : 'Пользователь' ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Информация о профиле</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Имя пользователя:</strong></div>
                        <div class="col-sm-9"><?= Html::encode($user->username) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Email:</strong></div>
                        <div class="col-sm-9"><?= Html::encode($user->email) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Роль:</strong></div>
                        <div class="col-sm-9"><?= $user->isAdmin() ? 'Администратор' : 'Пользователь' ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Дата регистрации:</strong></div>
                        <div class="col-sm-9"><?= Yii::$app->formatter->asDate($user->created_at) ?></div>
                    </div>

                    <div class="mt-4">
                        <?= Html::a('Редактировать профиль', ['update'], ['class' => 'btn btn-primary me-2']) ?>
                        <?= Html::a('Сменить пароль', ['change-password'], ['class' => 'btn btn-outline-primary']) ?>
                    </div>
                </div>
            </div>

            <!-- Статистика -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Статистика</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h3><?= $user->getCartItemsCount() ?? 0 ?></h3>
                                <p class="text-muted mb-0">Товаров в корзине</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h3>0</h3>
                                <p class="text-muted mb-0">Заказов</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h3>0 BYN</h3>
                                <p class="text-muted mb-0">Всего потрачено</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>