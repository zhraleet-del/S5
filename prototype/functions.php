<?php
/**
 * Summary of get_projets
 * @return array
 */
function get_projets(){
    $fichier =__DIR__.'/data/projets.json';
    if(!file_exists($fichier)){
        return[];
    }
    $contenu_json=file_get_contents($fichier);
    $projets=json_decode($contenu_json,true);
    return is_array($projets)?$projets:[];
}
/**
 * Summary of get_skills
 * @return array
 */
function get_skills(){
    $fichier =__DIR__.'/data/skills.json';
    if(!file_exists($fichier)){
        return[];
    }
    $contenu_json=file_get_contents($fichier);
    $skills=json_decode($contenu_json,true);
    return is_array($skills)?$skills:[];
}
