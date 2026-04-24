<?php
/**
 * Script to verify all PHP files for syntax errors
 */

function checkPhpSyntax($directory) {
    $errors = [];
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $file) {
        if ($file->getExtension() === 'php') {
            $filePath = (string) $file;
            $output = [];
            $returnVar = 0;

            exec(sprintf('php -l %s 2>&1', escapeshellarg($filePath)), $output, $returnVar);

            if ($returnVar !== 0) {
                $errors[$filePath] = implode("\n", $output);
            }
        }
    }

    return $errors;
}

echo "Checking PHP syntax in 'app' directory...\n";
echo str_repeat("=", 60) . "\n\n";

$errors = checkPhpSyntax(__DIR__ . '/app');

if (empty($errors)) {
    echo "✅ All PHP files are syntactically correct!\n";
    exit(0);
} else {
    echo "❌ Found " . count($errors) . " file(s) with syntax errors:\n\n";
    foreach ($errors as $file => $error) {
        echo "File: " . str_replace(__DIR__, '.', $file) . "\n";
        echo "Error: " . $error . "\n";
        echo str_repeat("-", 60) . "\n";
    }
    exit(1);
}
