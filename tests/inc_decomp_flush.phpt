--TEST--
Incremental decompression returns all flushed data without retaining unused memory
--FILE--
<?php
$enc = zstd_compress_init();
$dec = zstd_uncompress_init();
foreach ([600000, 200000, 131073] as $len) {
    $data = substr(str_repeat('abcdefghij', 60000), 0, $len);
    $chunk = zstd_compress_add($enc, $data);
    var_dump(zstd_uncompress_add($dec, $chunk) === $data);
}

$frame = zstd_compress('x');
$results = [];
$before = memory_get_usage();
for ($i = 0; $i < 100; $i++) {
    $results[] = zstd_uncompress_add(zstd_uncompress_init(), $frame);
}
var_dump(memory_get_usage() - $before < 1048576);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
