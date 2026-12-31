<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['biodata_form'])) {
    exit("Invalid access.");
}

unset($_SESSION['biodata']);   // clear any stale data from a previous attempt

$valid_universities = ["UPM", "UKM", "UM", "USM", "UTM"];

$data = [
    "name"       => trim($_POST['name'] ?? ''),
    "age"        => trim($_POST['age'] ?? ''),
    "gender"        => trim($_POST['gender'] ?? ''),
    "address"        => trim($_POST['address'] ?? ''),
    "email"        => trim($_POST['email'] ?? ''),
    "dob"        => trim($_POST['dob'] ?? ''),
    "height"        => trim($_POST['height'] ?? ''),
    "phone"        => trim($_POST['phone'] ?? ''),
    "color"        => trim($_POST['color'] ?? ''),
    "fbtwig"        => trim($_POST['fbtwig'] ?? ''),

    // add here "gender", "address", "email", "dob", "height", "phone", "color", and "fbtwig" fields for validation

    "photo"      => $_FILES['photo']['name'] ?? null,
    "university" => $_POST['university'] ?? '',
    "matricnum"  => trim($_POST['matricnum'] ?? '')
];

$abjad = 'abcdefghijklmnopqrstuvwxyz';

$errors = [];

// NAMA
if ($data['name'] == '') {
    $errors[] = "Please insert your name.";
}


// AGE
if (filter_var($data['age'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 100]
]) === false) {
    $errors[] = "Age must be an integer between 0 and 100.";
}


// GENDER
if (!in_array($data['gender'], ['male', 'female'], true)) {
    $errors[] = "Please select a valid sex.";
}


// ADDRESS
if ($data['address'] == '') {
    $errors[] = "Please insert your address.";
} elseif (strlen($data['address']) > 255) {
    $errors[] = "Address cannot exceed 255 characters.";
}


// EMAIL
if (
    filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false ||
    !preg_match('/.+@.*[Uu][Kk][Mm].*/', $data['email'])
) {
    $errors[] = "Please enter a valid email address.";
}


// DATE
$date = date('Y-m-d', strtotime($data['dob']));

if (!$date) {
    $errors[] = "Please enter a valid date of birth.";
}


// HEIGHT
if (filter_var($data['height'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 100, 'max_range' => 200]
]) === false) {
    $errors[] = "Height must be between 100 and 200 cm.";
}


// PHONE NUMBER
if (!preg_match('/^\+60\d{2}-\d{7}$/', $data['phone'])) {
    $errors[] = "Phone number must follow +60##-####### format.";
}


// COLOR
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $data['color'])) {
    $errors[] = "Please select a valid colour.";
}


// FB TWITTER IG
if (filter_var($data['fbtwig'], FILTER_VALIDATE_URL) === false) {
    $errors[] = "Please enter a valid URL.";
}

// PHOTO 
if ($data['photo'] == '') {
    $errors[] = "Select a valid photo.";
}


// UNIVERSITI
if (!in_array($data['university'], $valid_universities, true)) {
    $errors[] = "Please select a valid university.";
}


// MATRIC NUMBER
if ($data['matricnum'] == '') {
    $errors[] = "Please insert your matric number.";
}

// Add the upload logic
if (empty($errors)) {
    $file_name = $_FILES['photo']['name'];
    $file_size = $_FILES['photo']['size'];
    $file_tmp  = $_FILES['photo']['tmp_name'];

    // Extension (dari nama fail)
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // MIME type (dari browser)
    $file_mime = $_FILES['photo']['type'];

    // Semakan MIME tambahan guna finfo (lebih dipercayai)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $real_mime = $finfo->file($file_tmp);

    $target_name = uniqid() . '.' . $file_ext;
    $target_dir  = "uploads/";
    $target_file = $target_dir . $target_name;

    $extensions    = ["jpeg", "jpg", "png"];
    $allowed_mimes = ["image/jpeg", "image/png", "image/jpg"];

    if (!in_array($file_ext, $extensions)) {
        $errors[] = "Extension not allowed, please choose either a " .
                    implode(', ', $extensions) . " file.";
    }

    if ($file_size > 2097152) {
        $errors[] = 'File size must not more than 2 MB';
    }

    // Semak MIME dari browser DAN dari finfo
    if (!in_array($file_mime, $allowed_mimes) || !in_array($real_mime, $allowed_mimes)) {
        $errors[] = 'Only JPG, PNG, and JPEG files are allowed.';
    }

    if (file_exists($target_file)) {
        $errors[] = 'Sorry, file already exists.';
    }

    if (empty($errors)) {
        if (!move_uploaded_file($file_tmp, $target_file)) {
            $errors[] = "The photo could not be saved in the uploads folder.";
        } else {
            $data['photo'] = $target_name;
        }
    }
}
// if (empty($errors)) {
//     $file_name = $_FILES['photo']['name'];
//     $file_size = $_FILES['photo']['size'];
//     $file_tmp  = $_FILES['photo']['tmp_name'];
//     $file_type = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

//     $file_name_parts = explode('.', $file_name);
//     $file_ext = strtolower(end($file_name_parts));
//     $target_name = uniqid() . '.' . $file_ext;   // unique() generates a unique filename to avoid collisions
//     $target_dir  = "uploads/";
//     $target_file = $target_dir . $target_name;

//     $extensions = array("jpeg", "jpg", "png");

//     if (in_array($file_ext, $extensions) === false) {
//         $errors[] = "Extension not allowed, please choose either a " .
//             implode(', ', $extensions) . " file.";
//     }

//     if ($file_size > 2097152) {
//         $errors[] = 'File size must not more than 2 MB';
//     }

//     $allowed_types = ['image/jpeg', 'image/png', 'image/jpg']; // MIME
//     if (!in_array($file_type, $allowed_types)) {
//         $errors[] = 'Only JPG, PNG, and JPEG files are allowed.';
//     }

//     if (file_exists($target_file)) {
//         $errors[] = 'Sorry, file already exists.';
//     }

//     if (empty($errors)) {
//         if (!move_uploaded_file($file_tmp, $target_file)) {
//             $errors[] = "The photo could not be saved in the uploads folder.";
//         } else {
//             $data['photo'] = $target_name;
//         }
//     }
// }


// VALIDATION ERROR
if (!empty($errors)) {
    echo "<h2>Validation Errors</h2>";
    echo "<ul>";

    foreach ($errors as $error) {
        echo "<li>" . $error . "</li>";
    }

    echo "</ul>";

    echo count($errors) . " error(s) detected.";
    exit();
}

$_SESSION['biodata'] = $data;

$_FILES['photo']['name'];
$_FILES['photo']['tmp_name'];
$_FILES['photo']['size'];
$_FILES['photo']['type'];
$_FILES['photo']['error'];

// var_dump($data);
// exit; Debugging purposes only. Comment out or remove when done.
?>

<!-- HTML -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validate Biodata</title>
</head>

<body>
    <h1>Validate Biodata</h1>
    <p>Please review your information before saving.</p>
    <form action="save_biodata.php" method="post">
        <table border="1" cellpadding="10">
            <tr>
                <td>Name:</td>
                <td><?= htmlspecialchars($data['name']); ?></td>
            </tr>
            <tr>
                <td>Age:</td>
                <td><?= htmlspecialchars($data['age']); ?></td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td><?= htmlspecialchars($data['gender']); ?></td>
            </tr>
            <tr>
                <td>Address:</td>
                <td><?= nl2br(htmlspecialchars($data['address'])); ?></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><?= htmlspecialchars($data['email']); ?></td>
            </tr>
            <tr>
                <td>Date of Birth:</td>
                <td><?= htmlspecialchars(date("d-m-Y", strtotime($data['dob']))); ?></td>
            </tr>
            <tr>
                <td>Height:</td>
                <td><?= htmlspecialchars($data['height']); ?></td>
            </tr>
            <tr>
                <td>Tel:</td>
                <td><?= htmlspecialchars($data['phone']); ?></td>
            </tr>
            <tr>
                <td>My Favorite Color:</td>
                <td><?= htmlspecialchars($data['color']); ?></td>
            </tr>
            <tr>
                <td>Fb/TW/IG:</td>
                <td><?= htmlspecialchars($data['fbtwig']); ?></td>
            </tr>
            <tr>
                <td>Photo:</td>
                <td><?= htmlspecialchars($data['photo']); ?></td>
            </tr>
            <tr>
                <td>My University:</td>
                <td><?= htmlspecialchars($data['university']); ?></td>
            </tr>
            <tr>
                <td>My Matric Number:</td>
                <td><?= htmlspecialchars($data['matricnum']); ?></td>
            </tr>
        </table>

        <hr>

        <button type="button" onclick="history.back()">Back</button>
        <input type="submit" name="biodata_validate" value="Save My Biodata">
    </form>



</body>

</html>