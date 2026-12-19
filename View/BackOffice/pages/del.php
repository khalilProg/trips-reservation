<?php
include_once __DIR__ . '/../../../src/Controller/theme.php';
$travelOfferC = new ThemeController();
$travelOfferC->deleteTheme($_GET["id"]);
header('Location:bib.php');
