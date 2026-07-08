<?php
spl_autoload_register(function ($class) {
    $path = str_replace("\\", "/", $class) . ".php";
    if (file_exists($path)) {
        require $path;
    } else {
        echo "Không tìm thấy file cho class: $class<br>";
    }
});