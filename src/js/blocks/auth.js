const $popup = $('.auth-popup');
const $close = $('.auth-popup__close');
const $tab = $('.auth-tab');
const $loginForm = $('.auth-form--login');
const $registerForm = $('.auth-form--register');
const $authButtons = $('.header-auth');
const $userMenu = $('.user-menu');
const $userNameSpan = $('.user-name');

$.ajax({
    url: 'php/routes/auth.php',
    type: 'POST',
    data: { action: 'check' },
    dataType: 'json',
    success: function(res) {
        if (res.status === 'logged_in') {
            showAuthorized(res.user_name, res.user_lastName);
        } else {
            showUnauthorized();
        }
    }
});

function showAuthorized(name, lastName) {
    $authButtons.hide();
    $userMenu.show();
    $userNameSpan.text(name + ' ' + lastName);
}

function showUnauthorized() {
    $authButtons.show();
    $userMenu.hide();
}

$('.header-auth__link').on('click', function() {
    $popup.addClass('active');
    $tab.removeClass('active').filter('[data-tab="login"]').addClass('active');
    $loginForm.show();
    $registerForm.hide();
    clearMessages();
});

$close.on('click', () => $popup.removeClass('active'));
$(window).on('click', function(e) {
    if ($(e.target).is('.auth-popup')) $popup.removeClass('active');
});

$tab.on('click', function() {
    const tabId = $(this).data('tab');
    $tab.removeClass('active');
    $(this).addClass('active');
    if (tabId === 'login') {
        $loginForm.show();
        $registerForm.hide();
    } else {
        $loginForm.hide();
        $registerForm.show();
    }
    clearMessages();
});

function clearMessages() {
    $('.auth-form__message').removeClass('success').html('');
}

$loginForm.on('submit', function(e) {
    e.preventDefault();
    const $form = $(this);
    const $msg = $form.find('.auth-form__message');
    $msg.html('').removeClass('success');

    $.ajax({
        url: 'php/routes/auth.php',
        type: 'POST',
        data: {
            action: 'login',
            email: $form.find('input[name="email"]').val(),
            password: $form.find('input[name="password"]').val()
        },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                $msg.addClass('success').html(res.message);
                showAuthorized(res.user_name, res.user_lastName);
                setTimeout(() => {
                    $popup.removeClass('active');
                    $loginForm[0].reset();
                }, 1000);
            } else {
                $msg.html(res.message);
            }
        },
        error: function() { $msg.html('Ошибка соединения'); }
    });
});

$registerForm.on('submit', function(e) {
    e.preventDefault();
    const $form = $(this);
    const $msg = $form.find('.auth-form__message');
    $msg.html('').removeClass('success');

    const password = $form.find('input[name="password"]').val();
    const confirm = $form.find('input[name="confirm_password"]').val();
    if (password !== confirm) {
        $msg.html('Пароли не совпадают');
        return;
    }

    $.ajax({
        url: 'php/routes/auth.php',
        type: 'POST',
        data: {
            action: 'register',
            name: $form.find('input[name="name"]').val(),
            lastName: $form.find('input[name="lastName"]').val(),
            middleName: $form.find('input[name="middleName"]').val(),
            phoneNumber: $form.find('input[name="phoneNumber"]').val(),
            email: $form.find('input[name="email"]').val(),
            password: password
        },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                $msg.addClass('success').html(res.message);
                setTimeout(() => {
                    $tab.removeClass('active').filter('[data-tab="login"]').addClass('active');
                    $loginForm.show();
                    $registerForm.hide();
                    $registerForm[0].reset();
                    $msg.html('');
                }, 1500);
            } else {
                $msg.html(res.message);
            }
        },
        error: function() { $msg.html('Ошибка соединения'); }
    });
});

$('.user-menu__trigger').on('click', function(e) {
    e.stopPropagation();
    $('.user-menu__dropdown').toggleClass('active');
});

$(document).on('click', function(e) {
    if (!$(e.target).closest('.user-menu').length) {
        $('.user-menu__dropdown').removeClass('active');
    }
});

$('.logout-btn').on('click', function() {
    $.ajax({
        url: 'php/logout.php',
        type: 'POST',
        success: function() {
            showUnauthorized();
            $('.user-menu__dropdown').removeClass('active');
            location.reload();
        }
    });
});