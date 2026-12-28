--TEST--
Incremental compression drains multiple output buffers on flush and finish
--FILE--
<?php
$first = random_bytes(65536);
$last = random_bytes(262144);
foreach ([null, file_get_contents(__DIR__ . '/data.dic')] as $dict) {
    $ctx = zstd_compress_init(3, $dict);
    $frame = zstd_compress_add($ctx, $first);
    var_dump(strlen($frame) > 16384);
    $frame .= zstd_compress_add($ctx, $last, true);
    var_dump(zstd_uncompress($frame, $dict) === $first . $last);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
