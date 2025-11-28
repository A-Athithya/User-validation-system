<?php

function showResult($label, $result)
{
    if ($result) {
        echo $label . " : Valid<br>";
    } else {
        echo $label . " : Invalid<br>";
    }
}
?>