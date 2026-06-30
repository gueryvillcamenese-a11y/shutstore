<?php

$urls = [
    'http://127.0.0.1:8000/storage/products/soccer_ball.jpg',
    'http://127.0.0.1:8000/storage/products/tennis_racket.jpg',
    'http://127.0.0.1:8000/storage/products/running_shoes.jpg',
];
foreach ($urls as $url) {
    $headers = @get_headers($url);
    $status = $headers ? explode(' ', $headers[0])[1] : 'FAIL';
    $parts = explode('/', rtrim($url, '/'));
    $name = end($parts);
    echo "$name => $status\n";
}
