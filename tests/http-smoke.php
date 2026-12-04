<?php
/*
 * Copyright © 2016-2026 Localzet Group. All rights reserved.
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
declare(strict_types=1);

$projectPath = dirname(__DIR__);
$runtimeName = 'http-smoke-' . bin2hex(random_bytes(8));
$runtimePath = $projectPath . '/runtime/' . $runtimeName;

if (!function_exists('proc_open') || !function_exists('posix_kill')) {
    fwrite(STDOUT, "HTTP smoke test skipped: process control is unavailable.\n");
    exit(0);
}

if (!mkdir($runtimePath, 0700, true)) {
    throw new RuntimeException('Could not create the HTTP smoke-test runtime directory.');
}

$port = reservePort();
$processLog = $runtimePath . '/process.log';
$process = proc_open(
    [PHP_BINARY, $projectPath . '/master', 'start'],
    [
        0 => ['pipe', 'r'],
        1 => ['file', $processLog, 'a'],
        2 => ['file', $processLog, 'a'],
    ],
    $pipes,
    $projectPath,
    array_merge(getenv(), [
        'SERVER_LISTEN' => "http://127.0.0.1:$port",
        'SERVER_COUNT' => '1',
        'SERVER_RELOADABLE' => 'false',
        'SERVER_FILE_PID' => $runtimeName . '/master.pid',
        'SERVER_FILE_STATUS' => $runtimeName . '/master.status',
        'SERVER_FILE_STDOUT' => $runtimeName . '/stdout.log',
        'SERVER_FILE_LOG' => $runtimeName . '/server.log',
        'LOG_FILE_NAME' => $runtimeName . '/application.log',
    ]),
);

if (!is_resource($process)) {
    removeDirectory($runtimePath);
    throw new RuntimeException('Could not start the Triangle application.');
}

if (isset($pipes[0]) && is_resource($pipes[0])) {
    fclose($pipes[0]);
}

try {
    $deadline = microtime(true) + 8;
    $response = null;

    do {
        if (!proc_get_status($process)['running']) {
            throw new RuntimeException('Triangle exited during startup: ' . readLog($processLog));
        }

        $response = requestHello($port);
        if ($response !== null) {
            break;
        }

        usleep(50_000);
    } while (microtime(true) < $deadline);

    if (!is_string($response)) {
        throw new RuntimeException('Triangle did not accept an HTTP request: ' . readLog($processLog));
    }

    if (!str_starts_with($response, 'HTTP/1.1 200') || !str_contains($response, 'Привет, Smoke!')) {
        throw new RuntimeException('The starter route returned an unexpected response: ' . $response);
    }
} finally {
    stopServer($process, $runtimePath);
    removeDirectory($runtimePath);
}

fwrite(STDOUT, "Triangle starter route HTTP smoke test passed.\n");

function reservePort(): int
{
    $socket = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);
    if (!is_resource($socket)) {
        throw new RuntimeException("Could not reserve a loopback port: $errorMessage ($errorCode)");
    }

    $address = stream_socket_get_name($socket, false);
    fclose($socket);

    return (int)substr(strrchr((string)$address, ':'), 1);
}

function requestHello(int $port): ?string
{
    $socket = @stream_socket_client("tcp://127.0.0.1:$port", $errorCode, $errorMessage, 0.2);
    if (!is_resource($socket)) {
        return null;
    }

    stream_set_timeout($socket, 3);
    fwrite($socket, "GET /hello/Smoke HTTP/1.1\r\nHost: localhost\r\nConnection: close\r\n\r\n");
    $response = stream_get_contents($socket);
    fclose($socket);

    return is_string($response) && $response !== '' ? $response : null;
}

function stopServer($process, string $runtimePath): void
{
    $status = proc_get_status($process);
    $masterPid = (int)$status['pid'];

    if ($status['running']) {
        proc_terminate($process, SIGTERM);
        $deadline = microtime(true) + 5;

        do {
            usleep(50_000);
            $status = proc_get_status($process);
        } while ($status['running'] && microtime(true) < $deadline);
    }

    foreach (glob($runtimePath . '/master.status.d/worker-*.json') ?: [] as $file) {
        $worker = json_decode((string)file_get_contents($file), true);
        $workerPid = (int)($worker['pid'] ?? 0);

        if (($worker['master_pid'] ?? null) === $masterPid && $workerPid > 1 && @posix_kill($workerPid, 0)) {
            @posix_kill($workerPid, SIGKILL);
        }
    }

    if ($status['running'] && $masterPid > 1) {
        if (function_exists('posix_getpgid') && @posix_getpgid($masterPid) === $masterPid) {
            @posix_kill(-$masterPid, SIGKILL);
        } else {
            proc_terminate($process, SIGKILL);
        }
    }

    proc_close($process);
}

function readLog(string $path): string
{
    return is_file($path) ? (string)file_get_contents($path) : '';
}

function removeDirectory(string $path): void
{
    if (!is_dir($path)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );

    foreach ($iterator as $file) {
        if ($file->isDir()) {
            rmdir($file->getPathname());
        } else {
            unlink($file->getPathname());
        }
    }

    rmdir($path);
}
