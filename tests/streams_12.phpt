--TEST--
compress.zstd reads all flushed data of an unfinished frame
--FILE--
<?php
$file = __DIR__ . '/streams_12.zst';
$data = str_repeat('abcdefgh', 12500);
$w = fopen('compress.zstd://' . $file, 'wb');
fwrite($w, $data);
fflush($w);
clearstatcache();
var_dump(file_get_contents('compress.zstd://' . $file) === $data);
fclose($w);
file_put_contents($file, zstd_compress($data));
var_dump(file_get_contents('compress.zstd://' . $file) === $data);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/streams_12.zst');
?>
--EXPECT--
bool(true)
bool(true)
