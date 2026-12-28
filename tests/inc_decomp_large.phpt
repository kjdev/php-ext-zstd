--TEST--
Incremental decompression grows the result across blocks and preserves earlier results
--FILE--
<?php
$prefix = random_bytes(262144);
$data = $prefix . str_repeat("large output\0", 180000);
foreach ([null, file_get_contents(__DIR__ . '/data.dic')] as $dict) {
    $enc = zstd_compress_init(3, $dict);
    $first = zstd_compress_add($enc, $prefix);
    $last = zstd_compress_add($enc, substr($data, strlen($prefix)), true);

    $dec = zstd_uncompress_init($dict);
    var_dump(zstd_uncompress_add($dec, '') === '');
    var_dump(zstd_uncompress_add($dec, $first[0]) === '');
    $a = zstd_uncompress_add($dec, substr($first, 1));
    $b = zstd_uncompress_add($dec, $last);
    // A flush may leave decoded bytes pending until the next input.
    var_dump(strlen($a) > 0 && ($a . $b) === $data);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
