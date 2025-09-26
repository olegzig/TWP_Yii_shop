<?php

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var string $content */

$cartCount = Yii::$app->user->isGuest ? 0 : \app\models\Cart::getTotalQuantity(Yii::$app->user->id);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body>
    <?php $this->beginBody() ?>

    <?php
    NavBar::begin([
        'brandLabel' => 'Магазин',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-lg navbar-dark bg-dark'],
    ]);

    $menuItems = [
        ['label' => 'Главная', 'url' => ['/site/index']],
        ['label' => 'О магазине', 'url' => ['/site/about']],
        ['label' => 'Контакты', 'url' => ['/site/contact']],
    ];

    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Войти', 'url' => ['/site/login']];
        $menuItems[] = ['label' => 'Регистрация', 'url' => ['/site/signup']];
    } else {
        $menuItems[] = ['label' => "Корзина ($cartCount)", 'url' => ['/cart/index']];
        $menuItems[] = ['label' => 'Личный кабинет', 'url' => ['/profile/index']];

        if (Yii::$app->user->identity->isAdmin()) {
            $menuItems[] = ['label' => 'Панель администратора', 'url' => ['/admin/index']];
        }

        $menuItems[] = (
            '<li class="nav-item">'
            . Html::beginForm(['/site/logout'])
            . Html::submitButton(
                'Выйти (' . Yii::$app->user->identity->username . ')',
                ['class' => 'nav-link btn btn-link']
            )
            . Html::endForm()
            . '</li>'
        );
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto'],
        'items' => $menuItems,
    ]);
    NavBar::end();
    ?>

    <div class="container mt-4">
        <?= \yii\bootstrap5\Alert::widget() ?>
        <?= $content ?>
    </div>

    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Магазин</h5>
                    <p>Лучшие товары по лучшим ценам</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>&copy; <?= date('Y') ?> Магазин. Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php $this->endBody() ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= Yii::getAlias('@web/js/cart.js') ?>"></script>
    <script>
        // Инициализация алертов Bootstrap
        document.addEventListener('DOMContentLoaded', function () {
            // Закрытие алертов по таймеру
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                const closeButton = alert.querySelector('.btn-close');
                if (closeButton) {
                    closeButton.addEventListener('click', function () {
                        alert.remove();
                    });
                }

                // Автоматическое закрытие через 3 секунды
                setTimeout(function () {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 3000);
            });
        });
    </script>
</body>

</html>
<?php $this->endPage() ?>