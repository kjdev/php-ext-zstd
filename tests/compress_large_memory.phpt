--TEST--
zstd_compress() writes multiple output chunks without a separate streaming buffer
--SKIPIF--
<?php
if (!function_exists('memory_reset_peak_usage')) die('skip requires PHP 8.2+');
if (!memory_get_usage()) die('skip requires Zend memory manager');
?>
--FILE--
<?php
$data = random_bytes(256 * 1024);
$dict = file_get_contents(__DIR__ . '/data.dic');
foreach ([null, $dict] as $d) {
    memory_reset_peak_usage();
    $start = memory_get_usage();
    $frame = zstd_compress($data, 3, $d);
    var_dump(memory_get_peak_usage() - $start < 320 * 1024);
    var_dump(zstd_uncompress($frame, $d) === $data);
    unset($frame);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
