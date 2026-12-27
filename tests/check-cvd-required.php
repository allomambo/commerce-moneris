<?php

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/vendor/yiisoft/yii2/Yii.php';

new yii\console\Application(['id' => 'cvd-check', 'basePath' => dirname(__DIR__)]);

function form(bool $requireCvd, ?string $cvd): allomambo\CommerceMoneris\models\MonerisPaymentForm
{
    $form = new allomambo\CommerceMoneris\models\MonerisPaymentForm();
    $form->requireCvd = $requireCvd;
    $form->number = '4242424242424242';
    $form->expiry = '1228';
    $form->cvd = $cvd;

    return $form;
}

$failed = false;

$requiredEmpty = form(true, null);
if ($requiredEmpty->validate()) {
    fwrite(STDERR, "FAIL: empty CVD was accepted while CVD is required\n");
    $failed = true;
}

$requiredPresent = form(true, '123');
if (!$requiredPresent->validate()) {
    fwrite(STDERR, "FAIL: valid CVD was rejected while CVD is required\n");
    $failed = true;
}

$optionalEmpty = form(false, null);
if (!$optionalEmpty->validate()) {
    fwrite(STDERR, "FAIL: empty CVD was rejected while CVD is optional\n");
    $failed = true;
}

if ($failed) {
    exit(1);
}

echo "OK: CVD is required only when enabled\n";
