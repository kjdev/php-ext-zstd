--TEST--
ob_zstd_handler handles buffered data across flush and final writes
--SKIPIF--
<?php
include dirname(__FILE__) . '/ob_skipif.inc';
?>
--ENV--
HTTP_ACCEPT_ENCODING=zstd
--GET--
ob=buffer
--FILE--
<?php
$first = random_bytes(131071);
$second = random_bytes(131072);
$frame = ob_zstd_handler($first, PHP_OUTPUT_HANDLER_START);
$frame .= ob_zstd_handler($second, PHP_OUTPUT_HANDLER_FLUSH);
$frame .= ob_zstd_handler('end', PHP_OUTPUT_HANDLER_FINAL);
var_dump(zstd_uncompress($frame) === $first . $second . 'end');
?>
--EXPECT--
bool(true)
