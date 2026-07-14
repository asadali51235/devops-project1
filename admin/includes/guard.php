<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/functions.php';

if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}
