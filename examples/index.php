<?php
require 'config.php';
require 'sections.php';

header("Content-Type: text/html; charset={$_CONFIG['encoding']};");

require_once($_CONFIG['root_path'] . 'jqGridLoader.php');

$jq_loader = new jqGridLoader();

$jq_loader->set('grid_path', 'grids' . DIRECTORY_SEPARATOR);

$jq_loader->set('pdo_dsn', $_CONFIG['pdo_dsn']);
$jq_loader->set('pdo_user', $_CONFIG['pdo_user']);
$jq_loader->set('pdo_pass', $_CONFIG['pdo_pass']);

if(isset($_SERVER['REMOTE_ADDR']) and in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'), true))
{
    $jq_loader->set('debug_output', true);
}

if(isset($_SERVER['HTTP_HOST']) and $_SERVER['HTTP_HOST'] == 'jqgrid-php.net')
{
    $jq_loader->addInitQuery("SET NAMES 'utf8'");
}

$jq_loader->autorun();

//-----------
// Get grid
//-----------

$grid = isset($_REQUEST['render']) && is_scalar($_REQUEST['render']) ? (string)$_REQUEST['render'] : 'jqSimple';
$grid = preg_replace('#[^a-zA-Z0-9_-]#', '', $grid); //safe

if(!is_file('grids/' . $grid . '.php') or !is_file('templates/' . $grid . '.php'))
{
    $grid = 'jqSimple';
}

//Most examples use simple grids without extra params
try
{
    $rendered_grid = $jq_loader->render($grid);
}
catch(jqGrid_Exception $e)
{
    $rendered_grid = 'console.error(' . json_encode($e->getMessage()) . ');';
}

//-----------
// Get sources
//-----------

$source_php = is_file('grids/' . $grid . '.php') ? file_get_contents('grids/' . $grid . '.php') : '';

if(is_file('grids/' . $grid . '2.php'))
{
    $source_php2 = file_get_contents('grids/' . $grid . '2.php');
}

if(is_file('grids/' . $grid . 'Details.php'))
{
    $source_php2 = file_get_contents('grids/' . $grid . 'Details.php');
}

$source_tpl = is_file('templates/' . $grid . '.php') ? file_get_contents('templates/' . $grid . '.php') : '';
$source_js = preg_match('#<script>(.+?)</script>#is', $source_tpl, $m) ? trim($m[0]) : '';

require 'templates/_layout.php';