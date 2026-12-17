<?php
$lang = 'ru';

$_CONFIG = array(
    'root_path' => dirname(__FILE__) . '/../php/',

    'encoding' => 'utf-8',

    'pdo_dsn' => 'pgsql:dbname=jqgrid_test;host=192.168.0.5;port=9999',
    'pdo_user' => 'jqgrid_test',
    'pdo_pass' => '',
);

#Local overrides (credentials etc.) - not committed to git
if(file_exists(dirname(__FILE__) . '/config.local.php'))
{
    require dirname(__FILE__) . '/config.local.php';
}
