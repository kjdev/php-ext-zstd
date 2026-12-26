--TEST--
zstd_uncompress() handles small frames and the output chunk boundary
--FILE--
<?php
$binary = random_bytes(131073);
foreach ([0, 1, 131071, 131072, 131073] as $size) {
    $data = substr($binary, 0, $size);
    $frame = zstd_compress($data);
    if (zstd_uncompress($frame) !== $data ||
        zstd_uncompress($frame . zstd_compress('next')) !== $data) {
        echo "Failed at $size bytes\n";
    }
}

// Single raw block containing three bytes, with a forged content size.
foreach ([2, 4] as $size) {
    $frame = "\x28\xb5\x2f\xfd\x20" . chr($size) . "\x19\0\0abc";
    var_dump(@zstd_uncompress($frame));
}
?>
--EXPECT--
bool(false)
bool(false)
