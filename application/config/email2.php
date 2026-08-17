<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol']    = 'smtp';
$config['smtp_host']   = 'smtp.gmail.com';
$config['smtp_port']   = 587;
$config['smtp_user']   = 'info@tsos.co.in';
$config['smtp_pass']   = 'kfmk dnyg opbh bnpc'; // Gmail App Password Never Modify This keep confi
$config['smtp_crypto'] = 'tls';

$config['mailtype']    = 'html';
$config['charset']     = 'utf-8';
$config['wordwrap']    = TRUE;

$config['newline']     = "\r\n";
$config['crlf']        = "\r\n";

$config['smtp_timeout'] = 30;
$config['smtp_keepalive'] = TRUE;
$config['validate'] = TRUE;