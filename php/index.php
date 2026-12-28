<?php
// PHP script entry point
$facebook = '';
$instagram = '';
$photos = array();
foreach (array('kitchen','vanity','wardrobe','office','living','dining') as $key) {
  $file = $key.'.jpg';
  if (is_file(__DIR__.'/'.$file)) { $photos[$key] = $file.'?v='.filemtime(__DIR__.'/'.$file); }
}
header('Content-Type: application/json');
echo json_encode(compact('facebook','instagram','photos'), JSON_HEX_TAG);
?>
