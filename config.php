<?php

// this file includes configuration values and is included everywhere
// it goes into github and so in turn it includes a file outside the
// github root that has secret information in (passwords and stuff)

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED   );

ini_set("pcre.jit",0); // needed on later versions of PHP to prevent memory access errors.

//error_reporting(E_ALL);
session_start();

require_once('../../wfo_p2_secrets.php'); // things we don't put in github
require_once('includes/language_codes.php');
require_once('includes/SolrIndex.php');

// we include the menu items from the static submodule 
// should fail gracefully
$pages_menu = array();
@include_once('www/pages/config.php');

// $system_message = null;
if(!isset($system_message)) $system_message = null;

// setting used by BotGuard to filter bad actors
define('WFO_BOTGUARD_ENABLED', isset($botguard_enabled) ? $botguard_enabled : true); // Turn botguard on and off. Defaults to on if not overridden in secrets file
define('WFO_BOTGUARD_DWELL_TIME', 5); // time in seconds to wait before being allowed access
define('WFO_BOTGUARD_WINDOW_DURATION', 30); // duration of window we measure requests over
define('WFO_BOTGUARD_MAXIMUM_REQUESTS', 10); // maximum number of requests during WFO_BOTGUARD_WINDOW_DURATION. Session is destroyed if this is exceeded.

// Location of the solr server
define('SOLR_QUERY_URI', $solr_query_uri); // from wfo_p2_secrets.php
define('SOLR_USER', $solr_user); // from wfo_p2_secrets.php
define('SOLR_PASSWORD', $solr_password); // from wfo_p2_secrets.php

// This will normally be the most recent.
define('WFO_DEFAULT_VERSION', $classification_version);

// The limit on the size of lists that can be downloaded
define('LIST_DOWNLOAD_LIMIT', 50000); // maximum records
define('LIST_DOWNLOAD_DIR', 'downloads/' ); // end in a slash
define('LIST_DOWNLOAD_DIR_MAX_SIZE', 100 ); // maximum size in megabytes
define('LIST_DOWNLOAD_FILE_TTL', 30); // maximum time to live of download files, minutes

// a file full of queue jumpers to be indexed at the start of the next run.
// this file is shared with the list API application
// must be www-data readable
define('INDEX_QUEUE_FILE_PATH', '../data/index_queue.txt'); 

/*
    Facet configuration
    Which facets are displayed on taxon pages and in the faceted searching
*/

// attributes
// these are the facets displayed in the attributes box on the
// taxon pages, and the order they are displayed.
$attribute_facets = array(
    8, // habit
    7, // IUCN Red
    2, // CITES
    9 // global zone

);

$map_facets = array(
    1, // Country ISO
    5, // TDWG Level 3 
);

// used to do the maps on family and genus pages
$map_choropleth_facet = 'wfo-f-1'; // Country ISO

// Text snippets are used for different classes of data, not just blocks of text
// in these cases we don't want to render them in places where the user will
// expect text
define('OVERRIDDEN_SNIPPET_CATEGORIES', array(
    'link-out', 
    'image-jpg')
);

// These are the data source to display summary stats for
// in the tools (link-out) card
define('LINK_OUT_DATA_SOURCE_IDS', array(
    'wfo-ss-1783', // PlantNet link-out
    'wfo-ss-1784' // NCBI Taxonomy
    )
);

// how do images work? We call the images server for them
define('IMAGE_CACHE_URI', 'https://wfo-image-cache.rbge.info/'); // end in slash

// The default heights that are used
// The basic image cache only supports specific sizes
// but a more sophisticated cache might do them dynamically.
define('IMAGE_CACHE_SIZES', array('150', '500', '1000')); // in size order small, medium, large

// these are the facets used in the search pages for filtering
// in the order provided
// 'exclude' in the solr_field facets are values we don't want to show as an option

$search_facets = array();

// dynamic facets are all in the same field and separated by prefixes
$search_facets[] = (object)array('kind' => 'facet_service', 'field_name' =>  "facet_values_ss", 'facet_prefix' => '8-'); // Habit (growth form)
$search_facets[] = (object)array('kind' => 'facet_service', 'field_name' =>  "facet_values_ss", 'facet_prefix' => '7-'); // IUCN Red List
$search_facets[] = (object)array('kind' => 'facet_service', 'field_name' =>  "facet_values_ss", 'facet_prefix' => '2-'); // CITES
$search_facets[] = (object)array('kind' => 'facet_service', 'field_name' =>  "facet_values_ss", 'facet_prefix' => '9-'); // Global Zones
$search_facets[] = (object)array('kind' => 'facet_service', 'field_name' =>  "facet_values_ss", 'facet_prefix' => '1-'); // country ISO codes
$search_facets[] = (object)array('kind' => 'facet_service', 'field_name' =>  "facet_values_ss", 'facet_prefix' => '5-'); // TDWG Level 3

$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "snippet_categories_ss", 'label' => 'Text category', 'exclude' => OVERRIDDEN_SNIPPET_CATEGORIES );
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "snippet_languages_ss", 'label' => 'Text language', 'exclude' => array('zz') ); // hidden language non-text things
// $search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "snippet_sources_ss", 'label' => 'Data source', 'exclude' => array());

$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "role_s", 'label' => 'Taxonomic status', 'exclude' => array());
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "nomenclatural_status_s", 'label' => 'Nomenclatural status', 'exclude' => array());
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "rank_s", 'label' => 'Taxonomic rank', 'exclude' => array());

$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "placed_in_phylum_s", 'label' => 'Phylum', 'exclude' => array());
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "placed_in_class_s", 'label' => 'Class', 'exclude' => array());
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "placed_in_order_s", 'label' => 'Order', 'exclude' => array());
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "placed_in_family_s", 'label' => 'Family', 'exclude' => array());
$search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "placed_in_genus_s", 'label' => 'Genus', 'exclude' => array());
// $search_facets[] = (object)array('kind' => 'solr_field', 'field_name' =>  "wfo-facet-sources_ss", 'label' => 'Facet data source', 'exclude' => array());

// used to render icons on the record page
define('IUCN_THREAT_FACET_ID', 7);
define('CITES_APPENDIX_FACET_ID', 2);

// the facets cache 
$facets_cache = @$_SESSION['facets_cache'];

// FIXME - THIS SHOULD ONLY REFRESH OCCASSIONALLY?
//if(!$facets_cache || @$_GET['facets_cache_refresh'] == 'true' || time() - $_SESSION['facets_cache_modified'] > 60*60*10){ // refreshes every 10 minutes

    $facets_cache = array();

    $query = array(
        'query' => "kind_s:wfo-facet",
        'limit' => 10000
    );
  
    $docs  = SolrIndex::getSolrDocs($query);
    foreach($docs as $doc){
        $facets_cache[$doc->id] = json_decode($doc->json_t);
    }


    $_SESSION['facets_cache'] = $facets_cache;
    $_SESSION['facets_cache_modified'] = time();


//}


// we do the same for sources of info
$sources_cache = @$_SESSION['sources_cache'];

if(!$sources_cache || @$_GET['sources_cache_refresh'] == 'true' || time() - $_SESSION['sources_cache_modified'] > 60*60*10){
    
    $sources_cache = array();

    $query = array(
        'query' => "kind_s:wfo-facet-source",
        'limit' => 10000
    );
  
    $docs  = SolrIndex::getSolrDocs($query);
    foreach($docs as $doc){
        $sources_cache[$doc->id] = json_decode($doc->json_t);
    }

    $_SESSION['sources_cache'] = $sources_cache;
    $_SESSION['sources_cache_modified'] = time();


}
