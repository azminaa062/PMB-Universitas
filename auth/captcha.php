<?php


$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

$captcha = '';

for($i = 0; $i < 6; $i++){

    $captcha .= $characters[rand(0, strlen($characters)-1)];

}

$_SESSION['captcha'] = $captcha;

echo $captcha;
?>