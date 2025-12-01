<?php defined('BASEPATH') OR exit('No direct script access allowed');

$config = array(
    'protocol' => 'smtp',
    'smtp_host' => 'ssl://smtp.googlemail.com', 
    'smtp_port' => 465,
    'smtp_user' => 'email_anda@gmail.com',   // Ganti dengan email Gmail Anda
    'smtp_pass' => 'password_app_anda',      // Ganti dengan App Password (Bukan password login biasa)
    'mailtype'  => 'html', 
    'charset'   => 'utf-8',
    'newline'   => "\r\n"
);