<?php

require_once __DIR__ . '/UrlSigning.php';

$options = getopt("r:p:k:s:e:i:t:");
$r = isset($options["r"]) ? $options["r"] : null;
$p = isset($options["p"]) ? $options["p"] : null;
$k = isset($options["k"]) ? $options["k"] : null;
$s = isset($options["s"]) ? $options["s"] : 'https';
$e = isset($options["e"]) ? $options["e"] : null;
$i = isset($options["i"]) ? $options["i"] : null;
$t = isset($options["t"]) ? $options["t"] : 'URL';

echo generateSignedUrl($s, $r, $p, $k, $e, $i, $t);

?>