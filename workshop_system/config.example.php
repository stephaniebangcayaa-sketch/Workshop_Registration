<?php
// Copy this file to config.php and fill in your hosting's database details.
// config.php is ignored by git, so your password is never uploaded to GitHub.
return [
    'host' => 'localhost',
    'user' => 'your_db_user',
    'pass' => 'your_db_password',
    'name' => 'your_db_name',
    'port' => 3306,

    // Email notifications. Choose ONE transport; leave 'mail_transport' empty to disable
    // (emails then stay "Pending" and can be sent later from Notification Management).
    'mail_transport'  => '',                     // 'smtp' or 'brevo' (HTTPS API)
    'mail_from'       => 'your.address@gmail.com',
    'mail_from_name'  => 'Workshop Secretariat',

    // smtp (XAMPP, VPS, Railway Pro). Gmail needs an App Password, not your normal password.
    'smtp_host'   => 'smtp.gmail.com',
    'smtp_port'   => 587,
    'smtp_secure' => 'tls',                      // 'tls' (587), 'ssl' (465) or 'none'
    'smtp_user'   => 'your.address@gmail.com',
    'smtp_pass'   => 'your-app-password',

    // brevo (use this on Railway Free/Trial/Hobby, which block SMTP)
    'brevo_api_key' => '',
];
