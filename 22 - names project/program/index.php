<?php

header('Content-Type: text/html; charset=utf-8');

require __DIR__ . '/inc/all.inc.php';


$overview = gen_names_overview();


render('index.view', [
    'overview' => $overview
]);