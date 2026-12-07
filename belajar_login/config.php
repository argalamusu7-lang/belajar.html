<?php
// Configuration values are supplied by the PHP/Apache process environment.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'db_bustracker');

define('APP_NAME', 'Tracker Bus Gorontalo');
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost/belajar_login/');

define('TELEGRAM_TOKEN', getenv('TELEGRAM_TOKEN') ?: '');

define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.resend.com');
define('SMTP_USER', getenv('SMTP_USER') ?: 'resend');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
define('MAIL_FROM', getenv('MAIL_FROM') ?: 'noreply@domainanda.com');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'UNG Bus Tracker');

define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');