<?php

if ($age >= 18) {
    echo 'Welcome';
} elseif ($age >= 14) {
    echo 'Only with parents';
} else {
    echo 'Come back later';
}

$label = $isOpen ? 'Open' : 'Closed';
