<?php

// Membuat helper input
function input(string $info): string
{
    echo "$info: ";
    return trim(fgets(STDIN));
}
