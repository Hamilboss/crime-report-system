<?php
declare(strict_types=1);

/** Set NCRMS_BASE_URL (for example, /crime-report-system) if the folder changes. */
function app_url(string $path = ''): string
{
    $base = rtrim(getenv('NCRMS_BASE_URL') ?: '/crime-report-system', '/');
    return $base . '/' . ltrim($path, '/');
}
