--TEST--
Dictionary compression round trips at the 64 KiB boundary
--FILE--
<?php
$binary = random_bytes(65537);
foreach ([file_get_contents(__DIR__ . '/data.dic'), str_repeat("raw\0dictionary", 64)] as $dict) {
    foreach ([0, 1, 65535, 65536, 65537] as $size) {
        $input = substr($binary, 0, $size);
        $compressed = zstd_compress($input, 3, $dict);
        $legacy = zstd_compress_dict($input, $dict, 3);
        if ($compressed !== $legacy ||
            zstd_uncompress_dict($compressed, $dict) !== $input ||
            zstd_uncompress($legacy, $dict) !== $input) {
            echo "Failed at $size bytes\n";
        }
    }
}
echo "Done\n";
?>
--EXPECT--
Done
