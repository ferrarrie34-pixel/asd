<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_auth(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return !empty($_SESSION['is_admin']);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function require_auth(): void
{
    if (!is_auth() && !is_admin()) {
        redirect('login.php');
    }
}

function payment_label(string $value): string
{
    return $value === 'cash'
        ? 'Наличными'
        : 'Переводом по номеру телефона';
}

function status_label(string $value): string
{
    return match ($value) {
        'approved' => 'Одобрена',
        'rejected' => 'Отклонена',
        default => 'На рассмотрении',
    };
}
