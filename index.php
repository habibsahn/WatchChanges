<?php

$path = $argv[1];

$currentStatus = [];

readPath($path, $currentStatus);
while (true) {
    clearChache($path);
    checkPath($path);
    sleep(1);
}

function readPath($path, &$filesMap) {
    $files = filemtime($path);
    if (is_dir($path)) {
        $files = scandir($path);
        foreach ($files as $file) {
            if ($file == '.' || $file === '..'){
                continue;
            }
            $fileName = $path.'/'.$file;
            $filesMap[$fileName] = filemtime($fileName);
            if (is_dir($fileName)) {
                readPath($fileName, $filesMap);
            }
        }
    }
}

function clearChache($path) {
    clearstatcache(false, $path);
}

function checkPath($path) {
    global $currentStatus;
    $newStatus = [];
    readPath($path, $newStatus);
    foreach ($currentStatus as $file => $time) {
        if (!isset($newStatus[$file])) {
            echo "Dosya \"$file\"silindi...".PHP_EOL;
        }else if ($newStatus[$file] !== $time) {
            echo "Dosya \"$file\"deki bilgiler guncellendi...".PHP_EOL;
        }
    }
    forEach ($newStatus as $file => $time) {
        if (!isset($currentStatus[$file])) {
            echo "Dosya \"$file\"olusturuldu...".PHP_EOL;
        }
    }
    $currentStatus = $newStatus;
}