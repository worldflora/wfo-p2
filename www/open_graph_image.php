<?php
/*

This will return a image appropriate for use as a
social media card.

https://ogp.me/

1200 x 650 px on average

*/

// this is what we will render
$wfo = substr($path_parts[0], 0, -4);
$record = new TaxonRecord($wfo . '-' . WFO_DEFAULT_VERSION);

// Replace path by your own font path
$font = '../data/arial.ttf';


$image_x = 1200;
$image_y = 650;

// Create the image
$im = imagecreatefrompng('images/open_graph_template.png');
//$im = imagecreatetruecolor($image_x, $image_y);

$text = $record->getFullNameStringPlain();

$text = str_replace('×','x', $text);
$text = str_replace('×','x', $text);

// If the line is too long we chop it by the subspecific ranks
$bbox = imagettfbbox(
    60, // font size
    0, // angle
    $font, 
    $text
);

$width = $bbox[2];

// is it greater than the width of the image - 30 pixel border it needs chopping
if($width > $image_x - 60){
    $text = chop_lines_by_spaces(explode(' ', $text), '', $image_x - 60);
}

// calculate how far down the page it comes
$line_breaks = substr_count($text, "\n");

$x = 340 - ($line_breaks * 30);

// Plant Name
imagettftext(
    $im,
    60, // size in points
    0, // angle
    30, // x
    $x, // y
    imagecolorallocate($im, 255, 255, 255), // colour
    $font, // font
    $text // the actual text
    );

// WFO ID
imagettftext(
    $im,
    40, // size in points
    0, // angle
    30, // x
    620, // y
    imagecolorallocate($im, 255, 255, 255), // colour
    $font, // font
    $wfo // the actual text
    );

// ROLE
switch ($record->getRole()) {
    case 'accepted':
       imagettftext(
            $im,
            40, // size in points
            0, // angle
            875, // x
            620, // y
            imagecolorallocate($im, 255, 255, 255), // colour
            $font, // font
            "ACCEPTED" // the actual text
        );
        break;
    case 'synonym':
       imagettftext(
            $im,
            40, // size in points
            0, // angle
            890, // x
            620, // y
            imagecolorallocate($im, 255, 255, 255),
            $font, // font
            "SYNONYM" // the actual text
        );
        break;
    case 'unplaced':
       imagettftext(
            $im,
            40, // size in points
            0, // angle
            875, // x
            620, // y
            imagecolorallocate($im, 255, 255, 255), // colour
            $font, // font
            "UNPLACED" // the actual text
        );
        break;
    case 'deprecated':
       imagettftext(
            $im,
            40, // size in points
            0, // angle
            790, // x
            620, // y
            imagecolorallocate($im, 255, 255, 255),
            $font, // font
            "DEPRECATED" // the actual text
        );
        break;
    default:
        # code...
        break;
}



// Using imagepng() results in clearer text compared with imagejpeg()
// Set the content-type
header('Content-Type: image/png');
imagepng($im);

function chop_lines_by_spaces($words, $text, $max_width){

        global $font;

        // get next word
        $word = array_shift($words);

        // how wide is it?
        $bbox = imagettfbbox(
            60, // font size
            0, // angle
            $font, 
            " $word"
        );

        $word_width = $bbox[2];

        // how wide is the last line
        $matches = array();
        if(preg_match('/(\n[^\n]*)$/', $text, $matches)){
            $last_line = $matches[1];
        }else{
            $last_line = $text;
        }
        $bbox = imagettfbbox(
            60, // font size
            0, // angle
            $font, 
            $last_line
        );

        $text_width = $bbox[2];

        // if we add this word will it make it too wide?
        if($text_width + $word_width > $max_width){
            $new_text = "$text\n$word";
        }else{
            if($text) $new_text = "$text $word";
            else $new_text = "$text$word";
        }

        if($words){
            // we have more to add
            return chop_lines_by_spaces($words, $new_text, $max_width);
        }else{
            // we are done adding words
            return $new_text;
        }


}