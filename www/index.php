<?php

// common header file included in all pages
require_once('../includes/TaxonRecord.php');
require_once('../includes/FacetDetails.php');
require_once('../includes/BotGuard.php');
require_once('../includes/render_functions.php');

// config variables
require_once('../config.php');

// this is the landing page that parses all the other calls
$path = parse_url($_SERVER["REQUEST_URI"],  PHP_URL_PATH);
$path_parts = explode('/', $path);
array_shift($path_parts); // lose the first always blank one

// some things we never handle
if($path_parts[0] == 'js') return false;
if($path_parts[0] == 'theme') return false;
if($path_parts[0] == 'downloads') return false;
if($path_parts[0] == 'style') return false;
if($path_parts[0] == 'data') return false;

// images
if(preg_match('/\.jpg$/i', $path)) return false;
if(preg_match('/\.jpeg$/i', $path)) return false;
if(preg_match('/\.png$/i', $path) && !preg_match('/^wfo-[0-9]{10}\.png/', $path_parts[0]))  return false;
if(preg_match('/\.gif$/i', $path)) return false;

// default open graph meta tags that may be over ridden by other pages - especially the record.php
$open_graph_tags = array();
$open_graph_tags[] = '<meta property="og:title" content="World Flora Online">';
$open_graph_tags[] = '<meta property="og:type" content="website">';
$open_graph_tags[] = '<meta property="og:description" content="An Online Flora of All Known Plants. Supporting the Global Strategy for Plant Conservation">';
$open_graph_tags[] = '<meta property="og:image" content="https://'. $_SERVER['SERVER_NAME'] .'/images/open_graph_default.png">';
$open_graph_tags[] = '<meta property="og:image:width" content="1200">';
$open_graph_tags[] = '<meta property="og:image:height" content="630">';

// other things are handled by specific scripts
if(preg_match('/^wfo-[0-9]{10}$/', $path_parts[0])){
    // we are viewing a name or taxon
    BotGuard::check();
    require_once('record.php');
}elseif( preg_match('/^wfo-[0-9]{10}\.png/', $path_parts[0]) ){
    // no BotGuard for the card as we want everyone to render it.
    require_once('open_graph_image.php');
}elseif($path_parts[0] == 'search'){
    BotGuard::check();
    require_once('search.php');
}elseif($path_parts[0] == 'pages'){
    BotGuard::check();
    require_once('page.php');
}elseif($path_parts[0] == 'csv'){
    BotGuard::check();
    require_once('csv.php');
}elseif(!$path_parts[0]){
    // all else fails render the home page
    BotGuard::check();
    require_once('home.php');
}else{
    // finally return false for anything else
    return false;
}

