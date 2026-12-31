
<?php
session_start();

// ─── Guard clause: GET tanpa id → reject ───
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['id'])) {
    exit('Use edit.php to open an entry for editing.');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? null;
    $test_id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($test_id === false) {
        http_response_code(400);
        exit('Invalid entry ID.');
    }

    $id = $test_id;

    require_once "db.php";

    // ─── GET handler: load record ───
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("SELECT * FROM myguestbook WHERE id = :record_id");
        $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            http_response_code(404);
            exit('Entry not found.');
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}


// ─── POST handler: update record ───
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_form'])) {

    require_once "db.php";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $comment = trim($_POST['comment'] ?? '');
        $id = $_POST['id'] ?? null;

        $test_id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $test_email = filter_var($email, FILTER_VALIDATE_EMAIL);

        if ($test_id === false || $name === '' || $comment === '' || $test_email === false) {
            http_response_code(400);
            exit('Please enter a name, a valid email address, and a comment.');
        }

        $id = $test_id;

        $stmt = $conn->prepare("UPDATE myguestbook SET user = :name, email = :email, comment = :comment
            WHERE id = :record_id");

        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);
        $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);

        $stmt->execute();

        $_SESSION['flash_message'] = 'Your comment was updated successfully.';
        header("Location:list.php");
        exit();

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $conn = null;
}
