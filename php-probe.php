<?php
header('Content-Type: text/plain; charset=utf-8');
echo 'php-ok ', function_exists('mail') ? 'mail-yes' : 'mail-no';
