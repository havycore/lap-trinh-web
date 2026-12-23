<?php
function ui_old(array $old, string $key, string $default = ''): string
{
    $val = $old[$key] ?? $default;
    $str = is_scalar($val) ? (string)$val : $default;
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function ui_error(array $errors, string $key): string
{
    $err = $errors[$key] ?? '';
    return is_scalar($err) ? (string)$err : '';
}

function ui_invalid_class(array $errors, string $key): string
{
    return ui_error($errors, $key) !== '' ? ' is-invalid' : '';
}

function ui_render_error(array $errors, string $key): void
{
    $err = ui_error($errors, $key);
    if ($err !== '') {
        echo '<small class="field-error">' . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . '</small>';
    }
}