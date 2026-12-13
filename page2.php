<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fieldsomw = isset($_POST['fieldsomw']) ? 'Yes' : 'No';
    $fieldsomm = isset($_POST['fieldsomm']) ? 'Yes' : 'No';
    $fieldsomp = isset($_POST['fieldsomp']) ? 'Yes' : 'No';
    $fieldsomt = isset($_POST['fieldsomt']) ? 'Yes' : 'No';
    $fieldsomg = isset($_POST['fieldsomg']) ? 'Yes' : 'No';
    $fieldsomc = isset($_POST['fieldsomc']) ? 'Yes' : 'No';

    $pnumi     = htmlspecialchars(trim($_POST['pnumi'] ?? ''));
    $min_cap   = htmlspecialchars(trim($_POST['min_capacity'] ?? ''));
    $max_cap   = htmlspecialchars(trim($_POST['max_capacity'] ?? ''));
    $mainis    = htmlspecialchars(trim($_POST['mainis'] ?? ''));

    $dir = __DIR__ . '/data';
    $uploadDir = __DIR__ . '/uploads';

    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $file = $dir . '/manufacturers.jsonl';
    $image_name = null;
    $is_valid_image = true;

    if (isset($_FILES['adImage']) && $_FILES['adImage']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['adImage']['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array(strtolower($ext), $allowed_extensions)) {
            $error_message = "Sorry, only image files are allowed (jpg, jpeg, png, gif, webp).";
            $is_valid_image = false;
        } else {
            $image_name = uniqid('img_', true) . '.' . $ext;
            move_uploaded_file($_FILES['adImage']['tmp_name'], $uploadDir . '/' . $image_name);
        }
    }

    if ($is_valid_image) {
        $record = json_encode([
            'date'              => date('Y-m-d H:i:s'),
            'user'              => $_SESSION["username"],
            'phone_number'      => $pnumi,
            'wood'              => $fieldsomw,
            'metals'            => $fieldsomm,
            'plastics_polymers' => $fieldsomp,
            'textiles_fabrics'  => $fieldsomt,
            'glass_ceramics'    => $fieldsomg,
            'composites'        => $fieldsomc,
            'min_capacity'      => $min_cap,
            'max_capacity'      => $max_cap,
            'production_period' => $mainis,
            'product_image'     => $image_name,
        ], JSON_UNESCAPED_UNICODE);

        if (file_put_contents($file, $record . PHP_EOL, FILE_APPEND | LOCK_EX)) {
            $success_message = "Thank you،Your factory has been submitted, would you like to add more?";
        } else {
            $error_message = "Something went wrong while saving your data.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>manufacturer fill form</title>
    <link rel="stylesheet" href="forms.css">
</head>
<body>

    <?php echo "Welcome " . htmlspecialchars($_SESSION["username"]) . "<br><br>"; ?>
    
    <?php if ($success_message): ?>
        <p style="color: green;"><?php echo $success_message; ?></p>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div>
            <h1 class="big-title">What can you bring to life?</h1>
        </div>
        
        <div>
            <label for="adImage">products you've made</label><br>
            <input type="file" id="adImage" name="adImage" accept="image/*" class="my-input">
        </div>

        <div>
            <label for="fieldsomw">Wood & timber</label><br>
            <input type="checkbox" id="fieldsomw" name="fieldsomw" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsomm">Metals</label><br>
            <input type="checkbox" id="fieldsomm" name="fieldsomm" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsomp">Plastics & polymers</label><br>
            <input type="checkbox" id="fieldsomp" name="fieldsomp" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsomt">Textiles & fabrics</label><br>
            <input type="checkbox" id="fieldsomt" name="fieldsomt" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsomg">Glass & ceramics</label><br>
            <input type="checkbox" id="fieldsomg" name="fieldsomg" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsomc">Composites</label><br>
            <input type="checkbox" id="fieldsomc" name="fieldsomc" class="my-checkbox">
        </div>

        <div>
            <label for="min-cap">Minimum capacity</label><br>
            <input type="number" id="min-cap" name="min_capacity" class="my-input" required>
        </div>

        <div>
            <label for="max-cap">Maximum capacity</label><br>
            <input type="number" id="max-cap" name="max_capacity" class="my-input" required>
        </div>

        <div>
            <label for="pnumi">phone number</label><br>
            <input type="number" id="pnumi" name="pnumi" class="my-input" required>
        </div>

        <div>
            <label for="mainis">Production period for both quantities</label><br>
            <input type="text" id="mainis" name="mainis" class="my-input" required>
        </div>

        <button type="submit" id="submit">Submit</button>
        </br><br>
        <button type="button" id="submit" onclick="window.location.href='index.php'">Go back to main page</button>
    </form>

</body>
</html>