<?php
// router.php - route extensionless URLs to matching PHP files for PHP built-in server
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$docRoot = __DIR__;
$requested = realpath($docRoot . $uri);

if ($requested !== false && strpos($requested, $docRoot) === 0) {
    if (is_file($requested)) {
        return false;
    }
    if (is_dir($requested)) {
        $indexFile = $requested . DIRECTORY_SEPARATOR . 'index.php';
        if (is_file($indexFile)) {
            $_SERVER['SCRIPT_FILENAME'] = $indexFile;
            $currentDir = getcwd();
            chdir(dirname($indexFile));
            include $indexFile;
            chdir($currentDir);
            return true;
        }
    }
}

// Try direct PHP file match for extensionless routes
$phpFile = $docRoot . $uri . '.php';
if (is_file($phpFile)) {
    $_SERVER['SCRIPT_FILENAME'] = $phpFile;
    $currentDir = getcwd();
    chdir(dirname($phpFile));
    include $phpFile;
    chdir($currentDir);
    return true;
}

// If path ends with slash, try index.php inside that folder
if (substr($uri, -1) === '/') {
    $indexFile = $docRoot . rtrim($uri, '/') . '/index.php';
    if (is_file($indexFile)) {
        $_SERVER['SCRIPT_FILENAME'] = $indexFile;
        $currentDir = getcwd();
        chdir(dirname($indexFile));
        include $indexFile;
        chdir($currentDir);
        return true;
    }
}

// Fallback to default behavior
return false;
