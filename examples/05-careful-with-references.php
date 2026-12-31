<?php

foreach ($prices as &$price) {
    $price *= 1.1;
}
unset($price); // required!
