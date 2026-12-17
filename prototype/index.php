<?php
require_once'functions.php';
$projets= (get_projets());
$skills= (get_skills());
require 'index-template.php';