<?php
function welcome() {
    $month = date("m");
    $day = date("l");
    $monthLetters = date("F");
    $year = date("Y");


    return [$day, $month, $monthLetters];
};