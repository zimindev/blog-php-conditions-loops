<?php

for ($i = 1; $i <= 5; $i++) {
    echo $i, ' ';
}

while (($line = fgets($file)) !== false) {
    echo $line;
}

do {
    $code = random_int(1000, 9999);
} while (isset($used[$code]));
