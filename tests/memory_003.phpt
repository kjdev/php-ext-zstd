--TEST--
zstd_uncompress_add() avoids a full output chunk for small known-size frames
--SKIPIF--
<?php
if (!function_exists('memory_reset_peak_usage')) die('skip requires PHP 8.2+');
if (!memory_get_usage()) die('skip requires Zend memory manager');
?>
--FILE--
<?php
$ctx = zstd_uncompress_init();
foreach ([1, 512, 2048] as $size) {
    $data = random_bytes($size);
    $frame = zstd_compress($data);
    memory_reset_peak_usage();
    $start = memory_get_usage();
    $result = zstd_uncompress_add($ctx, $frame);
    var_dump(memory_get_peak_usage() - $start < 64 * 1024);
    var_dump($result === $data);
}

// A chunk can start with a frame header in the middle of a raw block.
$data = zstd_compress('x') . str_repeat('a', 100);
$header = "\x28\xb5\x2f\xfd\x20" . chr(strlen($data))
        . substr(pack('V', (strlen($data) << 3) | 1), 0, 3);
var_dump(zstd_uncompress_add($ctx, $header) === '');
var_dump(zstd_uncompress_add($ctx, $data) === $data);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
