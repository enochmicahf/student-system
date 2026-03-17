<?php
require_once __DIR__ . '/includes/helpers.php';

session_unset();
session_destroy();

session_start();
flash('success', 'You have been logged out.');
redirect_to('login.php');
