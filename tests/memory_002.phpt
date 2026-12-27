--TEST--
zstd_uncompress() avoids a full output chunk for small known-size frames
--SKIPIF--
<?php
if (!function_exists('memory_reset_peak_usage')) die('skip requires PHP 8.2+');
if (!memory_get_usage()) die('skip requires Zend memory manager');
?>
--FILE--
<?php
$data = str_repeat('abcd', 256);
$frame = zstd_compress($data);
memory_reset_peak_usage();
$start = memory_get_usage();
$result = zstd_uncompress($frame);
var_dump(memory_get_peak_usage() - $start < 64 * 1024);
var_dump($result === $data);
?>
--EXPECT--
bool(true)
bool(true)
