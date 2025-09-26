<?php

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var string $content */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - Админка</title>
    <?php $this->head() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => 'Панель администратора',
    'brandUrl' => ['/admin/index'],
    'options' => ['class' => 'navbar-expand-lg navbar-dark bg-dark'],
]);

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto'],
    'items' => [[
        'label' => 'Выйти (' . Yii::$app->user->identity->username . ')',
        'url' => ['/site/logout'],
        'linkOptions' => ['data-method' => 'post']
    ]],
]);
NavBar::end();
?>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-3">
                <?= Nav::widget([
                    'options' => ['class' => 'nav flex-column'],
                    'items' => [
                        ['label' => 'Главная', 'url' => ['/admin/index'], 'icon' => 'bi-house'],
                        ['label' => 'Товары', 'url' => ['/admin/products'], 'icon' => 'bi-box'],
                        ['label' => 'Сайт', 'url' => ['/site/index'], 'icon' => 'bi-globe'],
                    ],
                    'encodeLabels' => false,
                    'itemOptions' => ['class' => 'nav-item'],
                    'linkOptions' => ['class' => 'nav-link text-dark'],
                ]) ?>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <?= \yii\bootstrap5\Alert::widget() ?>
            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>