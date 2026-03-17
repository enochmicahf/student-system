<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

function require_login(): void
{
    if (!current_user()) {
        flash('error', 'Please sign in to continue.');
        redirect_to('login.php');
    }
}

function require_roles(array|string $roles): void
{
    require_login();

    if (!has_role($roles)) {
        flash('error', 'You do not have permission to access that page.');
        redirect_to('dashboard.php');
    }
}
