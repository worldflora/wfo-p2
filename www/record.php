<?php

$wfo = $path_parts[0];

$record = new TaxonRecord($wfo . '-' . WFO_DEFAULT_VERSION);
$page_title = "WFO: {$record->getFullNameStringPlain()} [{$record->getWfoId()}]";


/*
    Set up the open graph tags for a record page
    these will be rendered in the header
    They override the ones established in the index.php

*/


$open_graph_tags = array();
$open_graph_tags[] = '<meta property="og:title" content="'. $page_title  .'">'; // same as the page title
$open_graph_tags[] = '<meta property="og:type" content="article">'; // it is an article about the name/taxon

// description depends on the role
switch ($record->getRole()) {
    case 'accepted':
        $description = "Details of the plant {$record->getRank()} {$record->getFullNameStringPlain()}";
        break;
    case 'synonym':
        $accepted_record =  new TaxonRecord($record->getAcceptedId());
        $description = "Details of the name {$record->getFullNameStringPlain()}, a synonym of {$accepted_record->getFullNameStringPlain()}";
        break;
    case 'unplaced':
        $description = "Details of the name {$record->getFullNameStringPlain()}, an unplaced name in the World Flora Online.";
        break;
    case 'deprecated':
        $description = "Details of {$record->getFullNameStringPlain()}, a name deprecated in the World Flora Online.";
        break;
}

$open_graph_tags[] = "<meta property=\"og:description\" content=\"{$description}\">";
$open_graph_tags[] = "<meta name=\"description\" content=\"{$description}\">";

// url is the canonical one
$open_graph_tags[] = "<meta property=\"og:url\" content=\"https://list.worldfloraonline.org/{$record->getWfoId()}\">";
$open_graph_tags[] = "<link rel=\"canonical\" href=\"https://list.worldfloraonline.org/{$record->getWfoId()}\" />";
  
// image is auto generated
$open_graph_tags[] = '<meta property="og:image" content="https://'. $_SERVER['SERVER_NAME'] .'/'. $record->getWfoId() .'.png">';
$open_graph_tags[] = '<meta property="og:image:width" content="1200">';
$open_graph_tags[] = '<meta property="og:image:height" content="630">';

// modified and published times for an article
$open_graph_tags[] = "<meta property=\"article:published_time\" content=\"{$record->getClassificationCreatedDate()}\">";
$open_graph_tags[] = "<meta property=\"article:modified_time\" content=\"{$record->getModifiedDate()}\">";
$open_graph_tags[] = "<meta property=\"article:expiration_time\" content=\"{$record->getExpirationTime()}\">";

// we think of 'section' of the publication being the family - not the section rank
$family = $record->getFamily();
if($family){
    $open_graph_tags[] = "<meta property=\"article:section\" content=\"{$family->getNameString()}\">";
}

// authors
foreach ($record->getExpertsUris() as $author_uri) {
    $open_graph_tags[] = "<meta property=\"article:author\" content=\"{$author_uri}\">";
}

// just for twitter compatibility
$open_graph_tags[] = '<meta name="twitter:card" content="summary_large_image">';

require_once('../fragments/header.php');

// we need some stuff for the sharing buttons
// if we are not on the root server then we set utm_source to the end of the link so that humans can be redirected
// to this current server. n.b. this domain also has to be in the config of the root server for security
// or it could be used to redirect people anywhere
$utm_source = $_SERVER['SERVER_NAME'] == 'www.worldfloraonline.org' ? "" : "?utm_source={$_SERVER['SERVER_NAME']}";
$sharing_url = "https://list.worldfloraonline.org/{$record->getWfoId()}{$utm_source}";
$sharing_title = "{$record->getFullNameStringPlain()} [{$record->getWfoId()}]";
$sharing_body = "\nSee this entry about {$record->getFullNameStringPlain()} [{$record->getWfoId()}] in the World Flora Online.\n\n{$sharing_url}\n";
 
?>

<div class="container-lg">
    <form role="form" method="GET" action="search">
        <div class="row">
            <!-- main content -->
            <div class="col">
                <div data-bs-toggle="offcanvas" style="float: right;">
                    <button class="btn btn-outline-secondary d-lg-none icon-link" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#offcanvasResponsive"
                        aria-controls="offcanvasResponsive">Classification</button>
                </div>

                <button id="wfo-sharing-button" class="btn btn-outline-secondary dropdown-toggle" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false" data-bs-toggle="tooltip" data-bs-placement="right"
                    title="Click to share this page on social networks.">

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-share-fill" viewBox="0 0 16 16">
                        <path
                            d="M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.5 2.5 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5" />
                    </svg> Share

                </button>
                <ul class="dropdown-menu" style="z-index: 100000;">

                <!-- copy link -->
                <li><a class="dropdown-item icon-link" 
                            onclick="navigator.clipboard.writeText('<?php echo $sharing_url; ?>'); return false;">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-link" viewBox="0 0 16 16">
  <path d="M6.354 5.5H4a3 3 0 0 0 0 6h3a3 3 0 0 0 2.83-4H9q-.13 0-.25.031A2 2 0 0 1 7 10.5H4a2 2 0 1 1 0-4h1.535c.218-.376.495-.714.82-1z"/>
  <path d="M9 5.5a3 3 0 0 0-2.83 4h1.098A2 2 0 0 1 9 6.5h3a2 2 0 1 1 0 4h-1.535a4 4 0 0 1-.82 1H12a3 3 0 1 0 0-6z"/>
</svg>
                            Copy URL</a>
                    </li>

                    <!-- email -->
                    <?php 
    $mailto_query_string = array(
        'subject' => $sharing_title,
        'body' => $sharing_body
    );
    $mailto_query_string = http_build_query($mailto_query_string, null, null,  PHP_QUERY_RFC3986);
?>
                    <li><a class="dropdown-item icon-link" href="mailto:?<?php echo $mailto_query_string ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-envelope" viewBox="0 0 16 16">
                                <path
                                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                            email</a>
                    </li>

                    <!-- WhatsApp -->
                    <li><a class="dropdown-item icon-link"
                            href="whatsapp://send?text=<?php echo urlencode($sharing_body) ?>" target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-whatsapp" viewBox="0 0 16 16">
                                <path
                                    d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
                            </svg>
                            WhatsApp</a>
                    </li>

                    <!-- BlueSky -->
                    <li><a class="dropdown-item icon-link"
                            href="https://bsky.app/intent/compose?text=<?php echo urlencode($sharing_body)    ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-bluesky" viewBox="0 0 16 16">
                                <path
                                    d="M3.468 1.948C5.303 3.325 7.276 6.118 8 7.616c.725-1.498 2.698-4.29 4.532-5.668C13.855.955 16 .186 16 2.632c0 .489-.28 4.105-.444 4.692-.572 2.04-2.653 2.561-4.504 2.246 3.236.551 4.06 2.375 2.281 4.2-3.376 3.464-4.852-.87-5.23-1.98-.07-.204-.103-.3-.103-.218 0-.081-.033.014-.102.218-.379 1.11-1.855 5.444-5.231 1.98-1.778-1.825-.955-3.65 2.28-4.2-1.85.315-3.932-.205-4.503-2.246C.28 6.737 0 3.12 0 2.632 0 .186 2.145.955 3.468 1.948" />
                            </svg>
                            Bluesky</a>
                    </li>

                    <!-- Threads -->
                    <li><a class="dropdown-item icon-link"
                            href="https://threads.net/intent/post?text=<?php echo urlencode($sharing_url) ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-threads" viewBox="0 0 16 16">
                                <path
                                    d="M6.321 6.016c-.27-.18-1.166-.802-1.166-.802.756-1.081 1.753-1.502 3.132-1.502.975 0 1.803.327 2.394.948s.928 1.509 1.005 2.644q.492.207.905.484c1.109.745 1.719 1.86 1.719 3.137 0 2.716-2.226 5.075-6.256 5.075C4.594 16 1 13.987 1 7.994 1 2.034 4.482 0 8.044 0 9.69 0 13.55.243 15 5.036l-1.36.353C12.516 1.974 10.163 1.43 8.006 1.43c-3.565 0-5.582 2.171-5.582 6.79 0 4.143 2.254 6.343 5.63 6.343 2.777 0 4.847-1.443 4.847-3.556 0-1.438-1.208-2.127-1.27-2.127-.236 1.234-.868 3.31-3.644 3.31-1.618 0-3.013-1.118-3.013-2.582 0-2.09 1.984-2.847 3.55-2.847.586 0 1.294.04 1.663.114 0-.637-.54-1.728-1.9-1.728-1.25 0-1.566.405-1.967.868ZM8.716 8.19c-2.04 0-2.304.87-2.304 1.416 0 .878 1.043 1.168 1.6 1.168 1.02 0 2.067-.282 2.232-2.423a6.2 6.2 0 0 0-1.528-.161" />
                            </svg>
                            Threads</a>
                    </li>

                    <!-- MS Teams -->
                    <li><a class="dropdown-item icon-link"
                            href="https://teams.microsoft.com/share?href=<?php echo urlencode($sharing_url) ?>&msgText=<?php echo urlencode($sharing_body) ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-microsoft-teams" viewBox="0 0 16 16">
                                <path
                                    d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0m-2.238 9.488-.12-.002a5.2 5.2 0 0 0 .381-2.07V6.306a1.7 1.7 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.6 2.6 0 0 1-2.598 2.598z" />
                                <path
                                    d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.68.68 0 0 1-.682.682H.682A.68.68 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945z" />
                            </svg>
                            MS Teams</a>
                    </li>

                    <!-- Reddit -->
                    <li><a class="dropdown-item icon-link"
                            href="https://www.reddit.com/submit?url=<?php echo urlencode($sharing_url) ?>&title=<?php echo urlencode($sharing_title) ?>&body=<?php echo urlencode($sharing_body) ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-reddit" viewBox="0 0 16 16">
                                <path
                                    d="M6.167 8a.83.83 0 0 0-.83.83c0 .459.372.84.83.831a.831.831 0 0 0 0-1.661m1.843 3.647c.315 0 1.403-.038 1.976-.611a.23.23 0 0 0 0-.306.213.213 0 0 0-.306 0c-.353.363-1.126.487-1.67.487-.545 0-1.308-.124-1.671-.487a.213.213 0 0 0-.306 0 .213.213 0 0 0 0 .306c.564.563 1.652.61 1.977.61zm.992-2.807c0 .458.373.83.831.83s.83-.381.83-.83a.831.831 0 0 0-1.66 0z" />
                                <path
                                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.828-1.165c-.315 0-.602.124-.812.325-.801-.573-1.9-.945-3.121-.993l.534-2.501 1.738.372a.83.83 0 1 0 .83-.869.83.83 0 0 0-.744.468l-1.938-.41a.2.2 0 0 0-.153.028.2.2 0 0 0-.086.134l-.592 2.788c-1.24.038-2.358.41-3.17.992-.21-.2-.496-.324-.81-.324a1.163 1.163 0 0 0-.478 2.224q-.03.17-.029.353c0 1.795 2.091 3.256 4.669 3.256s4.668-1.451 4.668-3.256c0-.114-.01-.238-.029-.353.401-.181.688-.592.688-1.069 0-.65-.525-1.165-1.165-1.165" />
                            </svg>
                            Reddit</a>
                    </li>



                    <!-- Facebook -->
                    <li><a class="dropdown-item icon-link"
                            href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode($sharing_body) ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-facebook" viewBox="0 0 16 16">
                                <path
                                    d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                            </svg>
                            Facebook</a>
                    </li>

                    <!-- X/Twitter -->
                    <li><a class="dropdown-item icon-link"
                            href="https://x.com/intent/post?text=<?php echo urlencode($sharing_body) . "\n\n@TheWorldFlora"; ?>&hashtags=botany%2Cwfo"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-twitter-x" viewBox="0 0 16 16">
                                <path
                                    d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
                            </svg>
                            Twitter</a>
                    </li>

                    <!-- LinkedIn -->
                    <li><a class="dropdown-item icon-link"
                            href="https://www.linkedin.com/sharing/share-offsite/?text=<?php echo urlencode($sharing_body) ?>"
                            target="sharing">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-linkedin" viewBox="0 0 16 16">
                                <path
                                    d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z" />
                            </svg>
                            LinkedIn</a>
                    </li>

                </ul>


                <?php
    
    render_record_type_description($record);
    
    // header
    echo "<h1 style=\" position: relative;\">{$record->getFullNameStringHtml()}";
    
    echo "</h1>";
    echo "<p>{$record->getCitationMicro()}<br/>";

    // we load summary stats async because it needs another index call
    echo '<span id="taxonStatsSpan">&nbsp;</span>';
    echo '<script>';
    echo "\tconst placeholder = document.getElementById('taxonStatsSpan');\n";
    echo "\tfetch('/widget_taxon_stats.php?wfo_id={$record->getWfoId()}&path={$record->getNameDescendentPath()}&name_string={$record->getNameString()}&rank_string={$record->getRank()}').then(response => response.text()).then(text => placeholder.innerHTML = text)";        
    echo '</script>';

    echo "</p>"; // end of micro citation

      echo "<!-- link to accepted name -->";
    // link to accepted name
    if($record->getRole() == 'synonym'){
        $accepted = new TaxonRecord($record->getAcceptedId());
        echo '<p class="fw-bold fs-4" >Correct name: ';
        echo "<a href=\"{$accepted->getWfoId()}\">{$accepted->getFullNameStringHtml()}</a>";
        echo '</p>';
    }

    // Synonyms
    echo "<!-- synonyms -->";
    render_name_list($record->getSynonyms(), $record, "Synonyms", "Other names that are placed in this taxon but that are not the formally accepted name of this taxon.");

    // attributes (facets)
    $all_facets = $record->getFacets();

    // we just bung the facet metadata in the html and we can then use it in javascript for the popup
    echo "<!-- facet metadata -->";
    echo '<script type="application/json" id="facetsMetadata">';
    echo json_encode($all_facets, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
    echo '</script>';

    $facets = array(); // these are the facets to display - and in the correct order as defined in attribute_facets
    foreach($attribute_facets as $facet_id){ // attribute_facets is defined in the config.php
        if(isset($all_facets[$facet_id])) $facets[] = $all_facets[$facet_id];
    }
 
    echo "<!-- facets as attribute box -->";
    if($facets){
        
        // we have facets to render as attribute box

        echo '<div class="card shadow-sm bg-secondary-subtle">';
        echo '<div class="card-header">';
         echo '<span
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Features of this taxon. Click for provenance details." >Taxon Attributes</span>&nbsp;';
        echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($facets), 0)  .'</span> </div>';
        echo '<ul class="list-group  list-group-flush" style="max-height: 10em; overflow: auto;">';

        // work through the facets
        foreach($facets as $f){

            echo '<li class="list-group-item  list-group-item-action">';

            echo "<strong>{$f->facet_name}: </strong>";
            $spacer = '';

            // work through the facet values
            foreach($f->facet_values as $fv){
                echo $spacer;
                $spacer = '- ';

                // package the provenance data up into a data attribute
                $prov_data = (object)array(
                    'kind' => 'facet',
                    'facet_name' => $f->facet_name,
                    'facet_id' => $f->facet_id,
                    'facet_value' => $fv,
                    'taxon_wfo' => $record->getWfoId(), 
                    'taxon_name' => $record->getFullNameStringHtml()
                );

                $prov_json = urlencode(json_encode($prov_data));

                // render the actual facet value.
                // with link to open modal dialogue
                echo '<span ';
                echo ' data-bs-toggle="modal"';
                echo ' data-bs-target="#facetProvModal"';
                echo " data-facet-id=\"{$f->facet_id}\" ";
                echo " data-facet-value-id=\"{$fv->facet_value_id}\" ";
                echo ' data-taxon-name="'. base64_encode($record->getFullNameStringHtml()) .'" >';
                echo $fv->facet_value_name;
                // badge with the data source count 
                
                // we count the scores in the sources
                $number_scores = 0;
                foreach ($fv->sources as $source_id => $scores) {
                    $number_scores += count($scores);
                }

                echo "<span style=\"display:none;\" class=\"wfo-taxon-name\">{$record->getFullNameStringHtml()}</span>";
                echo '<span class="badge rounded-pill text-bg-light" style="font-size: 60%; vertical-align: super;">'. number_format($number_scores, 0)  .'</span>';
                echo '</span>';
                            
            } // end facet value

            echo '</li>';
    
        } // end facet

        echo '</ul>'; // end list group
        echo '</div>'; // end card


    } // having facets

    // mapping card
    echo "<!-- facets as map -->";
    $facets = array(); // these are the facets to display - and in the correct order as defined in map_facets
    foreach($map_facets as $facet_id){ // map_facets is defined in the config.php
        if(isset($all_facets[$facet_id])) $facets[$facet_id] = $all_facets[$facet_id];
    } 

  //  echo '<pre>';
 //   print_r($facets);
 //   echo '</pre>';

    if($facets){
        // we have facets to render as a map interface
        // we make a card
        // add the map
        // add each facet as a layer to the card

?>
                <!-- Taxon Map based on facets this ta -->
                <div class="card  shadow-sm  bg-secondary-subtle">
                    <div class="card-header">
                        <span data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Areas the taxon is found in. Click an area for provenance info.">Taxon Maps</span>
                        &nbsp;
                        <span class="badge rounded-pill text-bg-success"
                            style="font-size: 70%; vertical-align: super;"><?php echo number_format(count($facets), 0) ?></span>
                    </div>

                    <div id="map" class="container-fluid" style="min-height: 300px"></div>
                    <script>
                    // the map itself
                    const map = L.map('map').setView([33, 120], 1);

                    // the default base layer - streets 
                    const osm = L.tileLayer(
                        'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                        }).addTo(map);

                    // alternate base layer - topo
                    const openTopoMap = L.tileLayer(
                        'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: 'Map data: &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, <a href="http://viewfinderpanoramas.org">SRTM</a> | Map style: &copy; <a href="https://opentopomap.org">OpenTopoMap</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/">CC-BY-SA</a>)'
                        });

                    // labels for the layer control - base layers
                    const baseMaps = {
                        "Open Street Map": osm,
                        "Open Topology": openTopoMap
                    };

                    // labels for the layer control overlays
                    let overlayMaps = {};
                    <?php

        // we need a unique var for each layer
        $layer_count = 0;
        foreach($facets as $f_id => $f){
            $layer_count++;
            $layer_var = 'lg' . $layer_count;
            echo "let $layer_var = L.featureGroup();\n";                            
            foreach($f->facet_values as $fv){
                $path = "data/{$f_id}/{$fv->facet_value_code}.json";
                if(file_exists($path)){

                    // the actual polygon
                    $json = file_get_contents($path);

                    ?>

                    var p = L.geoJSON(<?php echo $json ?>, {
                        style: {
                            fillColor: 'blue',
                            fillOpacity: 0.5,
                            weight: 0
                        }
                    }).addTo(<?php echo $layer_var ?>);
                    p.openPopup();
                    p.on('click', function() {
                        const myModal = new bootstrap.Modal(document.getElementById('facetProvModal'));
                        const span = document.createElement('span');

                        span.setAttribute('data-facet-id', '<?php echo $f->facet_id ?>');
                        span.setAttribute('data-facet-value-id', '<?php echo $fv->facet_value_id ?>');
                        span.setAttribute('data-taxon-name',
                            '<?php echo base64_encode($record->getFullNameStringHtml()) ?>');

                        myModal.show(span);
                    });

                    <?php
                }
            }
            echo "$layer_var.addTo(map);\n";
            echo "overlayMaps['{$f->facet_name}'] = $layer_var;\n";
            
        } // end facet
?>

                    // we add a layer control to the map
                    const layerControl = L.control.layers(baseMaps, overlayMaps).addTo(map);
                    </script>

                </div>
                <?php

    }else{// end if we have a taxon map to render

        // we don't have a taxon map to render so do we want to render a choropleth map from a 
        // facet search and link it to the search reasults?
       // if($record->getRank() == 'genus' || $record->getRank() == 'family'){
        if( 
            in_array(
                $record->getRank(),
                array('family','genus')
            )){

            // do a search to get a facet with the country distributions in it
            $filters = array();
            $filters[] = 'classification_id_s:' . WFO_DEFAULT_VERSION;
            $filters[] = 'role_s:accepted';
            $filters[] = "placed_in_{$record->getRank()}_s:{$record->getNameString()}";

            // facet on a field we have in the configuration file.
            $facets = array();
            $facets[$map_choropleth_facet] = (object)array(
                    "type" => "terms",
                    'limit' => 200,
                    'mincount' => 1,
                    "field" => $map_choropleth_facet . '_ss'
            );
            
            $map_query = array(
                'query' => '*:*', // get everything
                'filter' => $filters,
                'limit' => 0, // return no docs - just facets
                'facet' => (object)$facets
            );

            $map_response = SolrIndex::getSolrResponse($map_query);
            $areas = array();


            if(
                isset($map_response->facets) // facets in the response
                && isset($map_response->facets->{$map_choropleth_facet}->buckets)  // buckets in this facet
                && $map_response->facets->{$map_choropleth_facet}->buckets) // some buckets
                
            {
                
                $buckets = $map_response->facets->{$map_choropleth_facet}->buckets;
                
                // highest one comes first
                $max = $buckets[0]->count;
                $area_count = 0;
                $facet_details = new FacetDetails($map_choropleth_facet);
                foreach($buckets as $bucket){
                    $areas[$bucket->val] = (object)array(
                        'name' => $facet_details->getFacetValueName($bucket->val),
                        'count' => $bucket->count,
                        'code' => $facet_details->getFacetValueCode($bucket->val),
                        'percent' => round($bucket->count/$max * 100)
                    );
                    if($bucket->count > 0 )$area_count++;
                }// build the areas


?>
                <div class="card shadow-sm bg-secondary-subtle">
                    <div class="card-header">
                        <span data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Areas this <?php echo $record->getRank()  ?> is found in. Click the map to search for subtaxa by area.">Summary
                            Map</span>
                        &nbsp;
                        <span class="badge rounded-pill text-bg-success"
                            style="font-size: 70%; vertical-align: super;"><?php echo number_format($area_count, 0) ?></span>
                    </div>

                    <div id="map" class="container-fluid" style="min-height: 300px">

                        <script>
                        // function to get a map color
                        function getChoroplethColors(d) {
                            return d > 90 ? '#800026' :
                                d > 80 ? '#BD0026' :
                                d > 70 ? '#E31A1C' :
                                d > 60 ? '#FC4E2A' :
                                d > 50 ? '#FD8D3C' :
                                d > 40 ? '#FEB24C' :
                                d > 30 ? '#FED976' :
                                d > 0 ? '#FFEDA0' :
                                '#DDDDDD';
                        }

                        // the map itself
                        const map = L.map('map').setView([33, 120], 1);

                        // the default base layer - streets 
                        const osm = L.tileLayer(
                            'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                            }).addTo(map);

                        <?php

                    echo "let lg = L.featureGroup();\n";                            
                    foreach($areas as $fv_id => $fv){
                        $path = "data/{$map_choropleth_facet}/{$fv->code}.json";
                        if(file_exists($path)){
                            // the actual polygon
                            $json = file_get_contents($path);

                            // we add properties to the polygon that we use
                            // for interaction in the map
                            $data = json_decode($json);

                            // density is used for the colour
                            $data->properties->density = $fv->percent;
                            
                            // build a query string used for the onclick action
                            $query_url = array(
                                'q' => '',
                                'search_type' => 'name',
                                'timestamp' => time(),
                                "placed_in_{$record->getRank()}_s[]" => $record->getNameString(),
                                "{$map_choropleth_facet}_ss[]" => $fv_id
                            );
                            $data->properties->query_url = 'search?' . http_build_query($query_url);

                            $data->properties->taxon_count = $fv->count;

                            // turn it back into json for use in the javascript
                            $json = json_encode($data);
                    ?>
                        var p = L.geoJSON(<?php echo $json ?>, {
                            style: feature => {
                                return {
                                    fillColor: getChoroplethColors(feature.properties.density),
                                    weight: 2,
                                    opacity: 1,
                                    color: 'white',
                                    dashArray: '3',
                                    fillOpacity: 0.7
                                };
                            },
                            onEachFeature: (feature, layer) => {
                                layer.on({
                                    'click': e => {
                                        window.location = e.target.feature.properties.query_url;
                                    }
                                });
                                const tt = feature.properties.tags["name:en"] + ": " + feature.properties
                                    .taxon_count + " taxa";
                                layer.bindTooltip(tt)
                                    .openTooltip();
                            }
                        }).addTo(lg);

                        <?php
                        } // file exists
                    } // for each area
 
                   echo "lg.addTo(map);\n";

            ?>
                        </script>
                    </div>
                </div>
                <!--end of choropleth -->

                <?php
            }
            }// end is genus or family for chloropleth map

        }// end chloropleth not taxon map


    // Load the tools associated but do it assync because it will
    // require another faceting search or two.
?>
                <div class="card shadow-sm bg-secondary-subtle" id="toolsCard">
                    <div class="card-header">
                        <span data-bs-toggle="tooltip" data-bs-placement="top"
                            title="External tools with data on this taxon">
                            Tools
                        </span>
                        <span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;"
                            id="toolsCardBadge"></span>
                    </div>
                    <div class="list-group  list-group-flush" id="toolsCardContent">
                        Loading ...
                    </div>
                </div>
                <script>
                ;
                const tc = document.getElementById('toolsCard');
                const tcc = document.getElementById('toolsCardContent');
                const tcb = document.getElementById('toolsCardBadge');
                fetch('/widget_taxon_link_outs.php?wfo_id=<?php echo $record->getWfoId() ?>')
                    .then(response => response.json())
                    .then(json => {
                        if (json.count > 0) {
                            tc.classList.remove('d-none');
                            tc.classList.add('d-block');
                            tcc.innerHTML = json.body;
                            tcb.innerHTML = json.count;
                        } else {
                            tc.classList.add('d-none');
                            tcc.innerHTML = '';
                        }
                    });
                </script>
                <?php

    render_snippets($record->getTextSnippets(), $record->getWfoId());

    // references    
    render_references($record->getNomenclaturalReferences(), 'Nomenclatural Resources', "Links to information useful for understanding the nomenclature of this name.");
    render_references($record->getTaxonomicReferences(), 'Taxonomic Sources', "Links information supporting the taxonomy accepted here.");
    render_references($record->getTreatmentReferences(), 'Other Treatments', "Other occurrences of this name that may be useful, including alternative taxonomic views.");

    // unplaced names
    render_name_list($record->getUnplacedNames(), $record, "Unplaced Names", "Names that experts have not yet placed in the classification.");


?>
            </div>
            <!-- Classificaton -->
            <div class="col-4 offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasResponsive"
                aria-labelledby="offcanvasResponsiveLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasResponsiveLabel">Classification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        data-bs-target="#offcanvasResponsive" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">

                    <div class="row" style="width: 100%">
                        <div class="col">
                            <div class="card shadow-sm bg-secondary-subtle" style="width: 100%">
                                <?php
                            
                            // taxonomic placement

                            // header
                            echo '<div class="card-header">';
                            if($record->getRole() == 'unplaced'){
                                    echo '<span
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="The genus part of the names suggests it could occur here in the classification, if it isn\'t synonymised." >Potential Placement</span>&nbsp;';
                            }else{
                                echo '<span
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="The position of the taxon within the classification." >Classification</span>&nbsp;';
                            }
                            
                            
                            // list depends on role
                            switch ($record->getRole()) {

                                // placement of a synonym
                                case 'synonym':
                                $accepted = new TaxonRecord($record->getAcceptedId());
                                $ancestors = $accepted->getPath(); // get the path to the root
                                $ancestors = array_reverse($ancestors); // reverse order
                                array_shift($ancestors); // remove 'code'
                                
                                // add badge
                                echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($ancestors), 0)  . '</span>';
                                echo '</div>'; // end header
                                echo '<div class="list-group  list-group-flush">'; // start list

                                // write in the path to the accepted name
                                render_ancestors($ancestors, false);

                                // add in self as a synonym
                                echo "<a href=\"{$record->getWfoId()}\" class=\"list-group-item list-group-item-action
                                    disabled\">";
                                    echo '<div class="row gx-1">';
                                        echo '<div class="col-4 text-end" style="font-size:90%">synonym:</div>';
                                        echo '<div class="col text-start fw-bold">' .
                                            $record->getFullNameStringNoAuthorsHtml() . '</div>';
                                        echo '</div>'; // end row
                                    echo "</a>";

                                break;

                                // Unplaced - we try and find something!
                                case 'unplaced':
                                    $candidates = $record->getAssociatedGenusNames();
                                    if($candidates){

                                    if(count($candidates) == 1 && $candidates[0]->getRole() == 'accepted'){
                                        $candidate = new TaxonRecord($candidates[0]->getId() . '-'. WFO_DEFAULT_VERSION); // convert to taxon object
                                        $ancestors = $candidate->getPath(); // get the path to the root
                                        $ancestors = array_reverse($ancestors); // reverse order
                                        array_shift($ancestors); // remove 'code'
                                        
                                        // add badge
                                        echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($ancestors), 0)  . '</span>';
                                        echo '</div>'; // end header
                                        echo '<div class="list-group  list-group-flush">'; // start list
                                        render_ancestors($ancestors, false); // write it out

                                    }else{
                                        
                                        // add badge
                                        echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($candidates), 0)  . '</span>';
                                        echo '</div>'; // end header
                                        echo '<div class="list-group  list-group-flush">'; // start list
                                        render_ancestors($candidates, false);
                                    }

                                    }else{
                                        // no badge
                                        echo '</div>'; // end header
                                        echo '<div class="list-group  list-group-flush">'; // start list   
                                        echo "<a class=\"list-group-item list-group-item-action disabled\">Unknown</a>";
                                    }
                                    break;

                                case 'deprecated':
                                    echo '</div>'; // end header
                                    echo '<div class="list-group  list-group-flush">'; // start list  
                                    echo "<a class=\"list-group-item list-group-item-action disabled\">Deprecated names will not be placed in the classification.</a>";
                                    break;

                                // by default we treat it like it is accepted
                                default:
                                    $ancestors = $record->getPath(); // get the path to the root
                                    $ancestors = array_reverse($ancestors); // reverse order
                                    array_shift($ancestors); // remove 'code'

                                    // badge
                                    echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($ancestors), 0)  . '</span>';
                                    echo '</div>'; // end header
                                    echo '<div class="list-group  list-group-flush">'; // start list
                                    render_ancestors( $ancestors, true);
                                    break;

                            } // end switch
                                ?>
                            </div>
                        </div>
                        <?php

                        // children
                        $kids = $record->getChildren();
                        if($kids){
                            echo '<div class="card shadow-sm bg-secondary-subtle" style="width: 100%">';
                            echo '<div class="card-header">';
                             echo '<span
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Direct descendants of this taxon." >Subtaxa</span>&nbsp;';
                            echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($kids), 0)  . '</span>  </div>';
                            echo '<div class="list-group  list-group-flush" style="max-height: 20em; overflow: auto;">';

                            for($i = 0; $i < count($kids); $i++){
                                $kid = $kids[$i];
                                echo "<a href=\"{$kid->getWfoId()}\" class=\"list-group-item  list-group-item-action\">{$kid->getFullNameStringHtml()}</a>";
                            }

                            echo '</div>'; // end list
                            echo '</div>'; // end card
                        
                        }

                        // Do we have siblings?
                        $parent = $record->getParent();
                        if($parent){
                            $siblings = $parent->getChildren();
                            if(count($siblings) > 1){

                                echo '<div class="card shadow-sm bg-secondary-subtle" style="width: 100%">';
                                echo '<div class="card-header">';
                                echo '<span
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="left"
                                        title="Taxa at the same level in the classification." >Sibling Taxa</span>&nbsp;';
                                echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($siblings), 0)  . '</span>  </div>';
                                echo '<div class="list-group  list-group-flush" style="max-height: 20em; overflow: auto;">';

                                for($i = 0; $i < count($siblings); $i++){
                                    $bro = $siblings[$i];
                                    $disabled = $bro->getId() == $record->getId() ? 'disabled' : '';
                                    echo "<a href=\"{$bro->getWfoId()}\" class=\"list-group-item  list-group-item-action $disabled\" >{$bro->getFullNameStringHtml()}</a>";
                                }

                                echo '</div>'; // end list
                                echo '</div>'; // end card

                            } // has more than one sibling
                        } // has parent

                        // taxonomic experts (included TENs and then Editors)
                        $experts = $record->getExperts();
                        if($experts){
                            echo '<div class="card shadow-sm bg-secondary-subtle" style="width: 100%">';
                            echo '<div class="card-header">';
                            echo '<span
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="left"
                                    title="Individuals and networks of experts who curate the taxonomy of this taxon in WFO Plant List" >Taxonomic Experts</span>&nbsp;';
                            echo '<span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($experts), 0)  . '</span>  </div>';
                            echo '<div class="list-group  list-group-flush" style="max-height: 20em; overflow: auto;">';

                            foreach($experts as $expert){
                                echo '<div class="list-group-item">';
                                echo $expert->name;
                                echo " ";
                                echo $expert->description;
                                echo '</div>';
                            }

                            echo '</div>'; // end list
                            echo '</div>'; // end card

                        }

                                      
                        ?>
                    </div> <!-- end col -->
                </div><!-- end row -->

            </div>
        </div>
</div>

</div>
</form>
</div>

<?php
require_once('../fragments/footer.php');

/**
 * Called to render all the snippet texts
 * but each category of snippet is then
 * rendered as its own card in the interface
 */
function render_snippets($snippets, $current_wfo_id){

//    echo '<pre>';
//    print_r($snippets);
//    echo '</pre>';

    if(count($snippets) == 0 ) return;

    echo '<div class="card">';
    echo '<div class="card-header bg-secondary-subtle">';

    // tabs in the header
    echo '<ul class="nav nav-tabs card-header-tabs">';
    //echo '<span class="nav-link disabled" >Text</span>';

    $first = true;
    foreach($snippets as $category => $snips){

        if($category == 'image-jpeg') continue;

        echo '<li class="nav-item">';

        // tool tip
        echo '<span
        data-bs-toggle="tooltip"
        data-bs-placement="top"
        title="'. ucfirst($category) .' text from published sources" >';

        // tab button
        if($first){
            echo '<button class="nav-link active" id="'. $category .'-tab" data-bs-toggle="tab" data-bs-target="#' . $category . '" type="button" role="tab" aria-controls="'. $category .'" aria-selected="true">';
            $first = false;
        }else{
            echo '<button class="nav-link" id="'. $category .'-tab" data-bs-toggle="tab" data-bs-target="#' . $category . '" type="button" role="tab" aria-controls="'. $category .'" aria-selected="false">';
        }
        echo ucfirst($category);
        echo ' <span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($snips), 0)  .'</span> ';
        echo '</button>';
        
        echo '</span>'; // end tooltip

        echo '</li>';
    }
    echo '</ul>'; // tab list
    
    echo '</div>'; // end header

    // body
    echo '<div class="card-body tab-content" style="max-height: 40em; overflow: auto;">';

    $first = true;
    foreach($snippets as $category => $snips){
        if($first){
            echo '<div class="tab-pane fade show active" id="'. $category .'" role="tabpanel" aria-labelledby="home-tab">';
            $first = false;
        }else{
            echo '<div class="tab-pane fade" id="'. $category .'" role="tabpanel" aria-labelledby="home-tab">';
        }
        render_snippet_category_body($category, $snips, $current_wfo_id);
        echo '</div>';
    }

    echo "</div>"; // card body
    echo '</div>'; // end card
   
}


// render one of the categories of snippet
function render_snippet_category_body($category, $snippets, $current_wfo_id){

    //print_r($snippets);

    $done_one = false;
    foreach($snippets as $snippet){

    //echo '<pre>';
    //print_r($snippet);

        // separator line
        if($done_one) echo "<hr/>";
        else $done_one = true;

        // the body
        echo '<p>';
        echo $snippet->body;
        echo '</p>';

        // Link to the source of the original CSV file - the data source
        $prov_data = (object)array(
            'kind' => 'snippet_source',
            'source_id' => $snippet->source_id
        );

        $prov_json = urlencode(json_encode($prov_data));

        echo '<p>';

        // What taxon is this a treatment of
        $name_link_id = 'wfo-' . rand(100000, 9999999);
        if($snippet->described_wfo_id == $current_wfo_id){
            echo "From a treatment of <span id=\"$name_link_id\">{$current_wfo_id}</span>";
            $name_id_to_load = $current_wfo_id;
        }else{
            echo "From a treatment of the <strong>synonym</strong> <span id=\"$name_link_id\">{$snippet->described_wfo_id}</span>";
            $name_id_to_load = $snippet->described_wfo_id;
        }
        
        // Where was it published
        $ref_link_id = 'wfo-' . rand(0, 1000000);
        echo " in <em id=\"{$ref_link_id}\">{$snippet->source_name}</em>";

        // and in what language
        echo " in  {$snippet->language_label}.";


?>
<script>
// set up an ajax call to populate the reference
fetch("/link_to_data_source.php?id=" + <?php echo $snippet->source_id ?>)
    .then(response => response.text())
    .then((text) => {
        // only replace the text if we are returned a useful value
        if (text) document.querySelector("#<?php echo $ref_link_id ?>").innerHTML = text;
    });

// set up an ajax call to populate the name scored
fetch("/link_to_name.php?id=" + "<?php echo $name_id_to_load; ?>")
    .then(response => response.text())
    .then((text) => {
        document.querySelector("#" + "<?php echo $name_link_id ?>").innerHTML = text;
    });
</script>

<?php

        echo ' <strong>Imported: </strong> ' . $snippet->imported;
        echo '&nbsp;[<a href="#" data-bs-toggle="modal" data-bs-target="#dataProvModal" data-wfoprov="' . $prov_json . '" style="cursor: pointer;">';
        echo  'Data provenance';
        echo '</a>]';

        // write the snippet metadata in as a string
        // we will fetch and render it in the modal if it is launched
        echo '<script type="application/json" class="wfo-row-metadata">';
        echo json_encode($snippet->metadata, JSON_PRETTY_PRINT | JSON_NUMERIC_CHECK);
        echo '</script>';

        echo '</p>';


    }


}


function render_references($refs_all, $title, $help = ''){

    // filter out undesirables
    $refs = array();

    if(!$refs_all) return $refs;

    foreach($refs_all as $ref){
        // we don't render the old plantlist links
        if(strpos($ref->uri, 'theplantlist.org')) continue;
        $refs[] = $ref;
    }

    // render nothing if we have nothing
    if(count($refs) == 0) return;
    
    // render the card
    echo '<div class="card shadow-sm bg-secondary-subtle">';
    echo '<div class="card-header">';
    echo '<span
        data-bs-toggle="tooltip"
        data-bs-placement="top"
        title="'. $help .'" >';
    echo $title;
    echo '</span>';
    echo ' <span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($refs), 0)  .'</span> </div>';
    echo '<div class="list-group  list-group-flush" style="max-height: 20em; overflow: auto;">';
    
    // people first
    foreach($refs as $ref){
        if ($ref->kind != 'person') continue;
        render_reference($ref);
    }
    // literature
    foreach($refs as $ref){
        if ($ref->kind != 'literature') continue;
        render_reference($ref);
    }
    // specimens
    foreach($refs as $ref){
        if ($ref->kind != 'specimen') continue;
        render_reference($ref);
    }
    // database
    foreach($refs as $ref){
        if ($ref->kind != 'database') continue;
        render_reference($ref);
    }

    echo '</div>'; // end list group
    echo '</div>'; // end card

}

function render_reference($ref){


    echo "<a href=\"{$ref->uri}\" class=\"list-group-item  list-group-item-action\" target=\"{$ref->kind}\">";
    echo '<div class="row">';

    echo '<div class="col-1 d-none d-md-block">'; 
    if($ref->thumbnailUri){
        echo "<img src=\"$ref->thumbnailUri\" style=\"max-width: 50px\" />";
    }else{
        switch ($ref->kind) {
            case 'database':
                echo '<img src="../images/database.png" style="max-width: 50px" />';
                break;
            case 'person':
                echo '<img src="../images/person.png" style="max-width: 50px; margin-top: 0.5em"/>';
                break;
            case 'literature':
                echo '<img src="../images/literature.png" style="max-width: 50px; margin-top: 0.5em"/>';
                break;
            case 'specimen':
                echo '<img src="../images/literature.png" style="max-width: 50px; margin-top: 0.5em"/>';
                break;
            default:
                echo '<div style=\"max-width: 50px\"  >&nbsp;</div>';
                break;
        }
    }
    echo '</div>';
    echo '<div class="col">';
    echo "<p><span class=\"fw-bold\">$ref->label</span><br/>$ref->comment</p>";
    echo '</div>';
    echo '</div>'; // end row
    echo "</a>";
}

function render_ancestors($ancestors, $disable_last = true){

            for($i = 0; $i < count($ancestors); $i++){
                $anc = $ancestors[$i];
                $disabled = $i == count($ancestors) - 1 &&  $disable_last ? 'disabled' : '';

                echo "<a href=\"{$anc->getWfoId()}\" class=\"list-group-item  list-group-item-action $disabled\">";
                echo '<div class="row gx-1">';
                echo '<div class="col-4 text-end" style="font-size:90%">' . $anc->getRank() . ':</div>';
                echo '<div class="col text-start fw-bold">' . $anc->getFullNameStringNoAuthorsHtml() .'</div>';
                echo '</div>'; // end row
                echo "</a>";
            }
}


function render_name_list($names, $record, $title, $help){

    if(!$names) return;

    echo '<div class="card shadow-sm bg-secondary-subtle">';
    echo '<div class="card-header">';
    echo '<span
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="'. $help .'" >';
    echo $title;
    echo '</span>';
    echo ' <span class="badge rounded-pill text-bg-success" style="font-size: 70%; vertical-align: super;">'. number_format(count($names), 0)  .'</span> </div>';
    echo '<div class="list-group  list-group-flush" style="max-height: 10em; overflow: auto;">';
    for($i = 0; $i < count($names); $i++){
        $n = $names[$i];

        // is this homotypic with the current record?
        if($n->getBasionymWfoId() == $record->getWfoId() || $record->getBasionymWfoId() == $n->getWfoId()){
            $status = "<span class=\"fw-bold\">[{$n->getNomenclaturalStatus()} : homotypic]</span>";
        }else{
            $status = "<span class=\"fw-bold\">[{$n->getNomenclaturalStatus()}]</span>";
        }

        echo "<a href=\"{$n->getWfoId()}\" class=\"list-group-item  list-group-item-action\">{$n->getFullNameStringHtml()} $status</a>";
    }
    echo '</div>'; // end list group
    echo '</div>'; // end card

}

?>