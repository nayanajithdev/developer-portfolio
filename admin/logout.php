<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

logoutAdminUser();
flash('success', 'You have been logged out.');
redirectTo('/admin/login.php');
