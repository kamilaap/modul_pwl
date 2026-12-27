<?php
function base_url(){
    return "http://localhost:8080/PHP_OOP_2503063_Kamila_Putri_Herlambang";
}

function url_segment($segment){
    $url = $_SERVER['REQUEST_URI'];
    $base = parse_url(base_url(), PHP_URL_PATH);
    $url = str_replace($base, '', $url);
    $url = trim($url, '/');
    $segments = explode('/', $url);
    return isset($segments[$segment - 1]) ? $segments[$segment - 1] : '';
}
?>