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
$filterAuthor  = isset($_GET['author'])   ? trim($_GET['author'])   : null;
$filterLevel  = isset($_GET['study_level'])   ? trim($_GET['study_level'])   : null;
$filterChapter   = isset($_GET['chapter']) ? trim($_GET['chapter']) : null;
$filterSubject = isset($_GET['subject']) ? trim($_GET['subject']) : null;
$filterType = isset($_GET['doc_type']) ? trim($_GET['doc_type']) : null;
$filterTitle  = isset($_GET['doc_search'])? trim($_GET['doc_search']): null;
$filterContent = isset($_GET['content'])  ? trim($_GET['content'])  : null;
$filterDate    = isset($_GET['date'])     ? trim($_GET['date'])     : null;

var_dump($filterAuthor);
var_dump($filterLevel);
var_dump($filterChapter);
var_dump($filterSubject);
var_dump($filterType);
var_dump($filterTitle);
var_dump($filterContent);
var_dump($filterDate);


$_SESSION['documentFilter'] = $db->filterDocument($filterAuthor, $filterLevel, $filterChapter, $filterSubject, $filterTitle, $filterContent, $filterDate, $filterType);
header("Location: documents.php");
?>
