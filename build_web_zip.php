<?php
/**
 * Appan Pharmacy Management System
 * Production Web ZIP Builder
 *
 * Usage:
 *   php build_web_zip.php [version] [output-directory]
 *
 * Example:
 *   php build_web_zip.php v1.0.0 dist
 *
 * This script packages the application source only. Runtime data under data/
 * is deliberately excluded so customer, stock, configuration and database
 * records are never shipped in a release archive.
 */

declare(strict_types=1);

const APP_TITLE = 'Appan Pharmacy Management System';

function fail(string $message): void
{
    fwrite(STDERR, "[ERROR] {$message}" . PHP_EOL);
    exit(1);
}

function normalizeVersion(string $version): string
{
    $version = trim($version);
    if ($version === '') {
        return 'development';
    }

    if (!preg_match('/^v?[0-9A-Za-z][0-9A-Za-z._+-]*$/', $version)) {
        fail('Invalid version string: ' . $version);
    }

    return str_starts_with($version, 'v') ? $version : 'v' . $version;
}

function isExcludedPath(string $relativePath): bool
{
    $relativePath = str_replace('\\', '/', $relativePath);
    $parts = explode('/', $relativePath);
    $name = end($parts);

    // Runtime/user data is never included. The empty data/ directory and
    // protective files are added explicitly after the source files.
    if ($parts[0] === 'data') {
        return true;
    }

    $excludedDirectories = [
        '.git',
        '.github',
        'node_modules',
        'dist',
        'release-output',
        'backups',
        'backup',
        'logs',
        'tmp',
        'temp',
        'cache',
        'sessions',
    ];

    foreach ($parts as $part) {
        if (in_array(strtolower($part), $excludedDirectories, true)) {
            return true;
        }
    }

    // Never package local secrets or runtime artifacts.
    if ($name === '.env' || str_starts_with($name, '.env.')) {
        return true;
    }

    if (in_array(strtolower($name), [
        'db_config.json',
        '.setup_token',
        '.attr_marker',
    ], true)) {
        return true;
    }

    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (in_array($extension, ['log', 'tmp', 'bak', 'old'], true)) {
        return true;
    }

    // Do not include previously generated release archives/checksums.
    if (
        $extension === 'zip' ||
        strtolower($name) === 'sha256sums.txt' ||
        str_ends_with(strtolower($name), '.sha256')
    ) {
        return true;
    }

    return false;
}

if (!class_exists(ZipArchive::class)) {
    fail('PHP ZipArchive extension is not enabled. Enable php_zip and retry.');
}

$root = __DIR__;
$version = normalizeVersion($argv[1] ?? getenv('GITHUB_REF_NAME') ?: 'development');
$outputDirectory = $argv[2] ?? ($root . DIRECTORY_SEPARATOR . 'dist');

if (!str_starts_with($outputDirectory, DIRECTORY_SEPARATOR) &&
    !preg_match('/^[A-Za-z]:[\\\\\/]/', $outputDirectory)) {
    $outputDirectory = $root . DIRECTORY_SEPARATOR . $outputDirectory;
}

if (!is_dir($outputDirectory) &&
    !mkdir($outputDirectory, 0755, true) &&
    !is_dir($outputDirectory)) {
    fail('Could not create output directory: ' . $outputDirectory);
}

$outputDirectory = realpath($outputDirectory);
if ($outputDirectory === false) {
    fail('Could not resolve output directory.');
}

$zipName = 'appanpharmacy-web-' . $version . '.zip';
$zipPath = $outputDirectory . DIRECTORY_SEPARATOR . $zipName;

if (is_file($zipPath) && !unlink($zipPath)) {
    fail('Could not replace existing ZIP: ' . $zipPath);
}

$zip = new ZipArchive();
$opened = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
if ($opened !== true) {
    fail('Could not create ZIP archive (ZipArchive code: ' . $opened . ').');
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

$addedFiles = 0;
$skippedFiles = 0;

foreach ($iterator as $fileInfo) {
    if (!$fileInfo->isFile() || $fileInfo->isLink()) {
        $skippedFiles++;
        continue;
    }

    $absolutePath = $fileInfo->getPathname();
    $relativePath = substr($absolutePath, strlen($root) + 1);
    $relativePath = str_replace('\\', '/', $relativePath);

    if (isExcludedPath($relativePath)) {
        $skippedFiles++;
        continue;
    }

    if (!$zip->addFile($absolutePath, $relativePath)) {
        $zip->close();
        @unlink($zipPath);
        fail('Could not add file to ZIP: ' . $relativePath);
    }

    $addedFiles++;
}

// Add an empty, protected runtime data directory.
// The setup wizard can create its own runtime files after installation.
$zip->addEmptyDir('data');
$zip->addFromString(
    'data/.htaccess',
    "Options -Indexes\n<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Deny from all\n</IfModule>\n"
);
$zip->addFromString(
    'data/README.txt',
    "This directory is reserved for Appan Pharmacy runtime data.\r\n" .
    "Do not upload database files, backups, or customer data into a public web directory.\r\n" .
    "The application requires this directory to be writable by the PHP process.\r\n"
);

if (!$zip->close()) {
    @unlink($zipPath);
    fail('Could not finalize ZIP archive.');
}

if (!is_file($zipPath) || filesize($zipPath) < 100) {
    @unlink($zipPath);
    fail('ZIP archive was not created correctly or is unexpectedly small.');
}

// Re-open and verify the archive can be read.
$verify = new ZipArchive();
if ($verify->open($zipPath) !== true) {
    @unlink($zipPath);
    fail('Generated ZIP failed archive verification.');
}

$hasFrontController = $verify->locateName('index.php') !== false;
$hasConfig = $verify->locateName('config/app.php') !== false;
$hasRuntimeData = $verify->locateName('data/README.txt') !== false;
$verify->close();

if (!$hasFrontController || !$hasConfig || !$hasRuntimeData) {
    @unlink($zipPath);
    fail('ZIP is missing one or more required application files.');
}

printf("[OK] %s package created.\n", APP_TITLE);
printf("[OK] Version: %s\n", $version);
printf("[OK] Files added: %d\n", $addedFiles);
printf("[INFO] Files/directories skipped: %d\n", $skippedFiles);
printf("[OK] Output: %s\n", $zipPath);
printf("[OK] Size: %s bytes\n", (string) filesize($zipPath));
