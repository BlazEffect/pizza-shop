<?php
require_once 'php/autoload.php';

use provider\MySQLProvider;

$mysql = new MySQLProvider();
$mysql->connect();
$connection = $mysql->getConnection();
?>

<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<title>Pizza&hungry интернет магазин</title>

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Main stylesheet file for application -->
        <link rel="stylesheet" href="/assets/css/main.min.css">

        <script defer type="text/javascript" src="/assets/js/jquery.min.js"></script>

        <!-- Main script file for application -->
        <script defer type="text/javascript" src="/assets/js/app.min.js"></script>
	</head>

	<body>
        <?
        include './layout/header.php' ?>

        <div class="darkening-main"></div>

		<main class="main">
            <!-- JS content -->
		</main>

        <div class="basket-popup">
            <div class="basket-popup__wrapper">
                <p class="basket-popup__header">Корзина</p>

                <span class="basket-popup__close"></span>

                <div class="basket-popup__products">
                    <!-- JS content -->
                </div>

                <div class="basket-popup__product-price">
                    Всего <span>&#8381;</span>
                </div>

                <form class="basket-popup__order-block order-block">
                    <div class="order-block__info">
                        <label for="">ФИО</label>
                        <input type="text" name="fio" class="order-block__input" placeholder="Никитин Никита Никитович">

                        <label for="">Телефон</label>
                        <input type="tel" name="telephone" class="order-block__input" placeholder="+7 (***) ***-**-**">

                        <label for="">Почта(e-mail)</label>
                        <input type="text" name="email" class="order-block__input" placeholder="email@email.ru">

                        <label for="">Адрес доставки</label>
                        <input type="text" name="address" class="order-block__input" placeholder="Волкова 112">
                    </div>

                    <div class="order-block__button">
                        <button type="submit" class="order-block__order-button">Оформить заказ</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="auth-popup">
            <div class="auth-popup__wrapper">
                <p class="auth-popup__header">Авторизация</p>
                <span class="auth-popup__close"></span>

                <div class="auth-tabs">
                    <span class="auth-tab active" data-tab="login">Вход</span>
                    <span class="auth-tab" data-tab="register">Регистрация</span>
                </div>

                <form class="auth-form auth-form--login" data-form="login">
                    <div class="auth-form__field">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="user@example.ru" required>
                    </div>
                    <div class="auth-form__field">
                        <label>Пароль</label>
                        <input type="password" name="password" placeholder="******" required>
                    </div>
                    <div class="auth-form__message"></div>
                    <button type="submit" class="auth-form__submit">Войти</button>
                </form>

                <form class="auth-form auth-form--register" data-form="register" style="display: none;">
                    <div class="auth-form__field">
                        <label>Имя *</label>
                        <input type="text" name="name" placeholder="Никита" required>
                    </div>
                    <div class="auth-form__field">
                        <label>Фамилия *</label>
                        <input type="text" name="lastName" placeholder="Никитин" required>
                    </div>
                    <div class="auth-form__field">
                        <label>Отчество</label>
                        <input type="text" name="middleName" placeholder="Никитович">
                    </div>
                    <div class="auth-form__field">
                        <label>Телефон *</label>
                        <input type="tel" name="phoneNumber" placeholder="+7 (***) ***-**-**" required>
                    </div>
                    <div class="auth-form__field">
                        <label>Email *</label>
                        <input type="email" name="email" placeholder="user@example.ru" required>
                    </div>
                    <div class="auth-form__field">
                        <label>Пароль *</label>
                        <input type="password" name="password" placeholder="******" required>
                    </div>
                    <div class="auth-form__field">
                        <label>Подтверждение пароля *</label>
                        <input type="password" name="confirm_password" placeholder="******" required>
                    </div>
                    <div class="auth-form__message"></div>
                    <button type="submit" class="auth-form__submit">Зарегистрироваться</button>
                </form>
            </div>
        </div>
	</body>
</html>
