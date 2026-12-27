--TEST--
zstd_compress() round trips binary inputs around the 64 KiB boundary
--FILE--
<?php
$binary = random_bytes(65537);
foreach ([0, 1, 65535, 65536, 65537] as $size) {
    $data = substr($binary, 0, $size);
    foreach ([-1, 0, 3, 9] as $level) {
        if (zstd_uncompress(zstd_compress($data, $level)) !== $data) {
            echo "Failed at $size bytes and level $level\n";
        }
    }
}
echo "Done\n";
?>
--EXPECT--
Done
