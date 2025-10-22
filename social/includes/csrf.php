<?php

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_input(): string {
    $token = csrf_token();
    $name = get_config()['security']['csrf_token_key'];
    return '<input type="hidden" name="'.e($name).'" value="'.e($token).'">';
}

function check_csrf(): void {
    $name = get_config()['security']['csrf_token_key'];
    $token = $_POST[$name] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'] ?? '', (string)$token)) {
        http_response_code(400);
        exit('Invalid CSRF token');
    }
}
