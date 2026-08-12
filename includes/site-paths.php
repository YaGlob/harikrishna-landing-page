<?php
if (!isset($assetBase)) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($scriptDir !== '' && $scriptDir !== '.' && isset($scriptDir[0]) && $scriptDir[0] === '/' && !preg_match('#^[A-Za-z]:#', $scriptDir)) {
        $assetBase = rtrim($scriptDir, '/') . '/';
    } else {
        $assetBase = '/' . basename(dirname(__DIR__)) . '/';
    }
}

$siteRoot = rtrim($assetBase, '/');
$landingSlug = 'cardiologist-in-chennai';
$landingUrl = basename($siteRoot) === $landingSlug
    ? $siteRoot
    : $siteRoot . '/' . $landingSlug;
$thankYouUrl = $landingUrl . '/thank-you';
$homeUrl = $landingUrl . '#home';
