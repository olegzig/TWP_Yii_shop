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
        'options' => ['class' => 'nav flex-column'],
        'items' => [
            [
                'label' => '<i class="bi-house"></i> Главная',
                'url' => ['/admin/index'],
                'linkOptions' => ['class' => 'nav-link text-dark']
            ],
            [
                'label' => '<i class="bi-box"></i> Товары',
                'url' => ['/admin/products'],
                'linkOptions' => ['class' => 'nav-link text-dark']
            ],
            [
                'label' => '<i class="bi-globe"></i> Сайт',
                'url' => ['/site/index'],
                'linkOptions' => ['class' => 'nav-link text-dark']
            ],
        ],
        'encodeLabels' => false,
    ]);
    NavBar::end();
    ?>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-dark"
                                href="<?= Yii::$app->urlManager->createUrl(['/admin/index']) ?>">
                                <i class="bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark"
                                href="<?= Yii::$app->urlManager->createUrl(['/admin/products']) ?>">
                                <i class="bi-box"></i> Товары
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark"
                                href="<?= Yii::$app->urlManager->createUrl(['/site/index']) ?>">
                                <i class="bi-globe"></i> Сайт
                            </a>
                        </li>
                    </ul>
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