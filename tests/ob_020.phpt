--TEST--
ob_zstd_handler avoids full streaming buffers for a small complete response
--SKIPIF--
<?php
include dirname(__FILE__) . '/ob_skipif.inc';
if (!function_exists('memory_reset_peak_usage')) die('skip requires PHP 8.2+');
if (!memory_get_usage()) die('skip requires Zend memory manager');
?>
--ENV--
HTTP_ACCEPT_ENCODING=zstd
--GET--
ob=memory
--FILE--
<?php
$data = str_repeat('abcd', 1024);
// Initialize $_SERVER before measuring the output handler.
isset($_SERVER['HTTP_ACCEPT_ENCODING']);
memory_reset_peak_usage();
$start = memory_get_usage();
$frame = ob_zstd_handler($data, PHP_OUTPUT_HANDLER_START | PHP_OUTPUT_HANDLER_FINAL);
var_dump(memory_get_peak_usage() - $start < 64 * 1024);
var_dump(zstd_uncompress($frame) === $data);
?>
--EXPECT--
bool(true)
bool(true)
