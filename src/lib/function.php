<?php
function transfoDuree($duree){
    return date('G\h i', mktime(0, $duree));
}
?>