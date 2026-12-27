--TEST--
zstd_compress() avoids a full streaming buffer for small inputs
--SKIPIF--
<?php
if (!function_exists('memory_reset_peak_usage')) die('skip requires PHP 8.2+');
if (!memory_get_usage()) die('skip requires Zend memory manager');
?>
--FILE--
<?php
$data = str_repeat('abcd', 256);
memory_reset_peak_usage();
$start = memory_get_usage();
$frame = zstd_compress($data);
var_dump(memory_get_peak_usage() - $start < 64 * 1024);
var_dump(zstd_uncompress($frame) === $data);
?>
--EXPECT--
bool(true)
bool(true)
