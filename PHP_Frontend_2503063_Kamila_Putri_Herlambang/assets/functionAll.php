<?php
function base_url()
{
    return "http://localhost:8080/PHP_Frontend_2503063_Kamila_Putri_Herlambang/";
}

function url_segment($segment)
{
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $baseFolder = trim(parse_url(base_url(), PHP_URL_PATH), '/');

    if ($baseFolder != '' && strpos($path, $baseFolder) === 0) {
        $path = trim(substr($path, strlen($baseFolder)), '/');
    }

    $pecah = explode('/', $path);

    return isset($pecah[$segment - 1]) ? $pecah[$segment - 1] : '';
}

function potong_text($tulisan, $count)
{
    $count = $count;
    $length = strlen($tulisan);

    if ($length > $count) {
        $i = $count;
        while ($i != 0) {
            if (substr($tulisan, $i, 1) == " ") {
                break;
            } else {
                $i = $i - 1;
            }
        }
        $tulisan = substr($tulisan, 0, $i);
        $tulisan = $tulisan;
    } else {
        $tulisan = $tulisan;
    }

    return $tulisan;
}
