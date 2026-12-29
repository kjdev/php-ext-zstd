--TEST--
ob_zstd_handler returns false without a started stream
--SKIPIF--
<?php
include dirname(__FILE__) . '/ob_skipif.inc';
?>
--ENV--
HTTP_ACCEPT_ENCODING=zstd
--GET--
ob=unstarted
--FILE--
<?php
// Collect first: output would prevent the START call from adding headers.
$results = [
    ob_zstd_handler('data', PHP_OUTPUT_HANDLER_FINAL),
    ob_zstd_handler('data', PHP_OUTPUT_HANDLER_FLUSH),
    ob_zstd_handler('data', PHP_OUTPUT_HANDLER_CLEAN),
];
$frame = ob_zstd_handler('data', PHP_OUTPUT_HANDLER_START | PHP_OUTPUT_HANDLER_FINAL);
$results[] = zstd_uncompress($frame);
$results[] = ob_zstd_handler('data', PHP_OUTPUT_HANDLER_FINAL);
array_map('var_dump', $results);
?>
--EXPECT--
bool(false)
bool(false)
bool(false)
string(4) "data"
bool(false)
