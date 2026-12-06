<?php

if (is_readable('vendor/autoload.php')) {
    require 'vendor/autoload.php';
} else {
    require_once 'IO/SoundFont.php';
}

$options = getopt("f:h");

function usage() {
    echo "Usage: php sfdump.php [-h] -f <sf2file>".PHP_EOL;
    echo "       php sfdump.php [-h] <sf2file>".PHP_EOL;
}

if (isset($options['f'])) {
    $sffile = $options['f'];
} else {
    // the old form: the file name as the first argument
    $sffile = null;
    foreach (array_slice($argv, 1) as $arg) {
        if ($arg !== '-h') {
            $sffile = $arg;
            break;
        }
    }
}
if (is_null($sffile) || ($sffile === '')) {
    usage();
    exit(1);
}
$opts = array('hexdump' => isset($options['h']) || in_array('-h', $argv, true));

$sfdata = file_get_contents($sffile);
$sf = new IO_SoundFont();
$sf->parse($sfdata);
$sf->dump($opts);
