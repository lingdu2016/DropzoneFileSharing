
<?php
echo "PHP版本：" . PHP_VERSION . "<br>";

echo "proc_open：" .
    (function_exists('proc_open') ? '可用' : '不可用') . "<br>";

echo "exec：" .
    (function_exists('exec') ? '可用' : '不可用') . "<br>";

echo "ZipArchive：" .
    (class_exists('ZipArchive') ? '可用' : '不可用') . "<br>";

echo "禁用函数：" . ini_get('disable_functions') . "<br>";

$dir = __DIR__ . '/uploads/.chunks';

echo "chunks目录存在：" . (is_dir($dir) ? '是' : '否') . "<br>";
echo "chunks目录可写：" . (is_writable($dir) ? '是' : '否') . "<br>";
