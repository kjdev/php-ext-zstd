--TEST--
zstd_uncompress() returns all flushed data of an unfinished frame
--FILE--
<?php
$dict = file_get_contents(__DIR__ . '/data.dic');
$bytes = random_bytes(600000);
foreach ([131073, 393217, 600000] as $len) {
    $data = substr($bytes, 0, $len);
    foreach ([null, $dict] as $d) {
        $ctx = zstd_compress_init(3, $d);
        $frame = zstd_compress_add($ctx, $data, false)
               . zstd_compress_add($ctx, "", false);
        if (zstd_uncompress($frame, $d) !== $data ||
            ($d !== null && zstd_uncompress_dict($frame, $d) !== $data)) {
            echo "Mismatch at $len bytes\n";
        }
    }
}
echo "OK\n";
?>
--EXPECT--
OK
