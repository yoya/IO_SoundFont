<?php

if (is_readable('vendor/autoload.php')) {
    require 'vendor/autoload.php';
} else {
    require_once 'IO/SoundFont.php';
}

$options = getopt("f:");

function usage() {
    echo "Usage: php sfrebuild.php -f <sf2file>".PHP_EOL;
    echo "ex) php sfrebuild.php -f test.sf2 > out.sf2".PHP_EOL;
}

if (isset($options['f']) === false) {
    usage();
    exit(1);
}
$sffile = $options['f'];

if ($sffile === "-") {
    $sffile = "php://stdin";
} else if (is_readable($sffile) === false) {
    usage();
    exit(1);
}

$sfdata = file_get_contents($sffile);

$sf = new IO_SoundFont();
try {
    $sf->parse($sfdata);
    $out = $sf->build();
} catch (Exception $e) {
    fprintf(STDERR, "%s".PHP_EOL, $e->getMessage());
    exit(1);
}
echo $out;

exit(0);
