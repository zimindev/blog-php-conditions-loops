<?php

$text = match ($status) {
    'new', 'waiting' => 'We are working on it',
    'done' => 'Ready!',
    default => 'Unknown status',
};
