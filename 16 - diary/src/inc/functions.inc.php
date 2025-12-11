<?php
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}