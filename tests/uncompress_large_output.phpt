--TEST--
Large frames with known and unknown sizes, dictionaries and trailing frames
--FILE--
<?php
$dict = file_get_contents(__DIR__ . '/data.dic');
$bytes = random_bytes(2097153);
$next = zstd_compress('next');
foreach ([131073, 393216, 393217, 786432, 1048577, 2097152, 2097153] as $len) {
    $data = substr($bytes, 0, $len);
    foreach ([null, $dict] as $d) {
        $ctx = zstd_compress_init(3, $d);
        $stream = zstd_compress_add($ctx, substr($data, 0, 8192))
                . zstd_compress_add($ctx, substr($data, 8192), true);
        $single = zstd_compress($data, 3, $d);
        foreach ([$single, $single . $next, $stream, $stream . $next] as $frame) {
            if (zstd_uncompress($frame, $d) !== $data ||
                ($d !== null && zstd_uncompress_dict($frame, $d) !== $data)) {
                echo "Mismatch at $len bytes\n";
            }
        }
    }
}
echo "OK\n";
?>
--EXPECT--
OK
