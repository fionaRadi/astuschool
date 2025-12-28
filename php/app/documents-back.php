<?php
/*
require_once("./config.php");

session_start();
require_once '../pdo.php';

error_reporting(E_ALL);
ini_set("display_errors", 1);


// Récupération des filtres
$filtreAuthor  = isset($_GET['auteur'])   ? trim($_GET['auteur'])   : null;
$filtreEtudes  = isset($_GET['etudes'])   ? trim($_GET['etudes'])   : null;
$filtreChap   = isset($_GET['chapitre']) ? trim($_GET['chapitre']) : null;
$filtreTitre   = isset($_GET['docsearch'])? trim($_GET['docsearch']): null;
$filtreContenu = isset($_GET['content'])  ? trim($_GET['content'])  : null;
$filtreDate    = isset($_GET['date'])     ? trim($_GET['date'])     : null;

// Préparation de la requête documents
$query = "
    SELECT 
        d.*
    FROM as_doc d 
    WHERE 1=1
";

$params = [];

if ($filtreAuthor) {
    $query .= " AND d.author LIKE :author";
    $params['author'] = "%" . $filtreAuthor . "%";
}

if ($filtreTitre) {
    $query .= " AND d.doc_name LIKE :doc_name";
    $params['doc_name'] = "%" . $filtreTitre . "%";
}

if ($filtreContenu) {
    $query .= " AND d.doc_content LIKE :doc_content";
    $params['doc_content'] = "%" . $filtreContenu . "%";
}

if ($filtreChap) {
    $query .= " AND d.subject LIKE :subject";
    $params['subject'] = "%" . $filtreChap . "%";
}

if ($filtreEtudes) {
    $query .= " AND d.study_lvl LIKE :study_lvl";
    $params['study_lvl'] = "%" . $filtreEtudes . "%";
}

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('DB error in documents-back.php: ' . $e->getMessage());
    $articles = [];
}

// Récupération des auteurs distincts
$pseudos = $pdo->query("
    SELECT DISTINCT author 
    FROM as_doc 
    WHERE author IS NOT NULL
")->fetchAll(PDO::FETCH_COLUMN);
*/

session_start();
require_once '../pdo.php';

error_reporting(E_ALL);
ini_set("display_errors", 1);

$db = new Mypdo();

// Récupération des filtres
$filtreAuthor  = isset($_GET['auteur'])   ? trim($_GET['auteur'])   : null;
$filtreEtudes  = isset($_GET['etudes'])   ? trim($_GET['etudes'])   : null;
$filtreChap   = isset($_GET['chapitre']) ? trim($_GET['chapitre']) : null;
$filtreCategorie = isset($_GET['categorie']) ? trim($_GET['categorie']) : null;
$filtreType = isset($_GET['type_doc']) ? trim($_GET['type_doc']) : null;
$filtreTitre  = isset($_GET['docsearch'])? trim($_GET['docsearch']): null;
$filtreTitre   = isset($_GET['docsearch'])? trim($_GET['docsearch']): null;
$filtreContenu = isset($_GET['content'])  ? trim($_GET['content'])  : null;
$filtreDate    = isset($_GET['date'])     ? trim($_GET['date'])     : null;

var_dump($filtreAuthor);
var_dump($filtreEtudes);
var_dump($filtreChap);
var_dump($filtreCategorie);
var_dump($filtreType);
var_dump($filtreTitre);
var_dump($filtreContenu);
var_dump($filtreDate);


$_SESSION['documentFilter'] = $db->filterDocument($filtreAuthor, $filtreEtudes, $filtreChap, $filtreCategorie, $filtreTitre, $filtreContenu, $filtreDate, $filtreType);
header("Location: documents.php");
?>
