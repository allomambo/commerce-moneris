<?php

$twig = file_get_contents(dirname(__DIR__) . '/templates/gateways/paymentForm.twig');
if ($twig === false) {
    fwrite(STDERR, "paymentForm.twig missing\n");
    exit(1);
}

$failed = false;

if (preg_match('/value:\s*paymentForm\.number/', $twig)) {
    fwrite(STDERR, "FAIL: card number is written back into the payment form HTML\n");
    $failed = true;
}

if (preg_match('/value:\s*paymentForm\.cvd/', $twig)) {
    fwrite(STDERR, "FAIL: CVD is written back into the payment form HTML\n");
    $failed = true;
}

if (!preg_match('/value:\s*paymentForm\.expiry/', $twig)) {
    fwrite(STDERR, "FAIL: expiry should still be redisplayed after a validation error\n");
    $failed = true;
}

if ($failed) {
    exit(1);
}

echo "OK: card number and CVD are not redisplayed; expiry is kept\n";
