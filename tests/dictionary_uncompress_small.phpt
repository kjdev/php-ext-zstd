--TEST--
Small dictionary frames preserve first-frame semantics and validate content size
--FILE--
<?php
$trained = file_get_contents(__DIR__ . '/data.dic');
$raw = str_repeat("product\0description", 128);
foreach ([$raw, $trained] as $dict) {
    foreach ([0, 1, 1024, 131071, 131072, 131073] as $size) {
        $data = substr(str_repeat($raw, 60), 0, $size);
        $frame = zstd_compress($data, 3, $dict);
        foreach ([$frame, $frame . zstd_compress('next', 3, $dict)] as $input) {
            if (zstd_uncompress($input, $dict) !== $data ||
                zstd_uncompress_dict($input, $dict) !== $data) {
                echo "Failed at $size bytes\n";
            }
        }
    }
}

// A three-byte raw block declares four bytes.
$invalid = "\x28\xb5\x2f\xfd\x20\x04\x19\0\0abc";
var_dump(@zstd_uncompress($invalid, $raw));
var_dump(@zstd_uncompress_dict($invalid, $raw));
?>
--EXPECT--
bool(false)
bool(false)
