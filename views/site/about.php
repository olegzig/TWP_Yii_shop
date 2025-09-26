<?php
use yii\bootstrap5\Html;

/** @var yii\web\View $this */

$this->title = 'О магазине';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-about">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="row">
        <div class="col-md-8">
            <p>Это простой интернет-магазин, разработанный на фреймворке Yii2.</p>
            
            <h3>Возможности магазина:</h3>
            <ul>
                <li>Просмотр каталога товаров</li>
                <li>Добавление товаров в корзину</li>
                <li>Регистрация и авторизация пользователей</li>
                <li>Личный кабинет</li>
                <li>Панель администратора для управления товарами</li>
            </ul>
        </div>
    </div>
</div>