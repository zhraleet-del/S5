<?php
/**
 * Summary of get_projets
 * @return array
 */
function get_tasks(){
    $fichier =__DIR__.'/data/tasks.json';
    if(!file_exists($fichier)){
        return[];
    }
    $contenu_json=file_get_contents($fichier);
    $tasks=json_decode($contenu_json,true);
    return is_array($tasks)?$tasks:[];
}