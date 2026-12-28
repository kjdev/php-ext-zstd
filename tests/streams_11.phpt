--TEST--
compress.zstd reads across input refills, block boundaries and concatenated frames
--FILE--
<?php
$file = __DIR__ . '/streams_11.zst';
$first = random_bytes(262145);
$last = str_repeat("compressed\0", 50000);
file_put_contents($file, zstd_compress($first) . zstd_compress($last));
foreach ([4093, 65536] as $size) {
    $fp = fopen('compress.zstd://' . $file, 'rb');
    stream_set_chunk_size($fp, $size);
    $out = fread($fp, 1);
    while (($part = fread($fp, $size)) !== false && $part !== '') {
        $out .= $part;
    }
    var_dump($out === $first . $last);
    fclose($fp);
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/streams_11.zst');
?>
--EXPECT--
bool(true)
bool(true)
