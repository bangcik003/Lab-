<?php
session_start();

// ─── Guard clause: GET tanpa id → reject ───
if ($_SERVER['REQUEST_METHOD'] === 'GET' && (!isset($_GET['id']))) {
  exit('Use list.php to open an entry for deleting.');
}

$id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
  http_response_code(400);
  exit('Invalid entry ID.');
} else {

  require_once "db.php";

  // ─── DELETE handler ───
  if (isset($_GET['id']))
    include "db.php";
  try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("DELETE FROM myguestbook WHERE id = :record_id");
    $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);
    $id = $_GET['id'];

    $stmt->execute();
    $_SESSION['flash_message'] = 'The comment was deleted successfully.';
    header("Location:list.php");
    exit();
  } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
  $conn = null;
}
