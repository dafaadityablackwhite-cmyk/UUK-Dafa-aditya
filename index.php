<?php
require_once __DIR__ . '/includes/init.php';
redirect(is_logged_in() ? 'rekap.php' : 'login.php');
