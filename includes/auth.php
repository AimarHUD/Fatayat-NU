<?php
declare(strict_types=1);

function require_login(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['admin_id'])) {
        redirect(base_url('admin/login.php'));
    }
}
