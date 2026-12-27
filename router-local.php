<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$uriPath = ltrim($uri, '/');
$docRoot = __DIR__;
$fullPath = realpath($docRoot.$uri);

if ($uri !== '/' && $fullPath && str_starts_with($fullPath, $docRoot) && is_file($fullPath)) {
    return false;
}

if ($uri === '/' || $uri === '/trang-chu') {
    require $docRoot.'/dash.php';
    return true;
}

if ($uri === '/random-cloudflare') {
    require $docRoot.'/random-cloudflare.php';
    return true;
}

if ($uri === '/api/random-cloudflare') {
    require $docRoot.'/app/ajax/global/default/random-cloudflare.php';
    return true;
}

// Basic .htaccess RewriteRule emulation for PHP built-in server.
$htaccess = @file($docRoot.'/.htaccess', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
foreach ($htaccess as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }
    if (!preg_match('/^RewriteRule\s+\^(.+)\$\s+(\S+)\s+\[([^\]]+)\]/i', $line, $m)) {
        continue;
    }

    $pattern = '#^'.$m[1].'$#';
    if (!preg_match($pattern, $uriPath)) {
        continue;
    }

    $target = preg_replace($pattern, $m[2], $uriPath);
    $flags = strtoupper($m[3]);
    $targetUrl = parse_url($target);
    $targetPath = $targetUrl['path'] ?? $target;
    $targetFile = realpath($docRoot.$targetPath);

    if (!$targetFile || !str_starts_with($targetFile, $docRoot) || !is_file($targetFile)) {
        continue;
    }

    if (!empty($targetUrl['query'])) {
        parse_str($targetUrl['query'], $rewrittenQuery);
        foreach ($rewrittenQuery as $key => $value) {
            $_GET[$key] = $value;
            $_REQUEST[$key] = $value;
        }
    }

    if (str_contains($flags, 'QSA') && !empty($_SERVER['QUERY_STRING'])) {
        parse_str($_SERVER['QUERY_STRING'], $existingQuery);
        foreach ($existingQuery as $key => $value) {
            $_GET[$key] = $value;
            $_REQUEST[$key] = $value;
        }
    }

    $_SERVER['SCRIPT_NAME'] = $targetPath;
    $_SERVER['PHP_SELF'] = $targetPath;
    require $targetFile;
    return true;
}

http_response_code(404);
require $docRoot.'/404.html';
