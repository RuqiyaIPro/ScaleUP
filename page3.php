<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mainif   = htmlspecialchars(trim($_POST['mainif'] ?? ''));
    $minf     = htmlspecialchars(trim($_POST['minf'] ?? ''));
    $maxf     = htmlspecialchars(trim($_POST['maxf'] ?? ''));
    $pnumi    = htmlspecialchars(trim($_POST['pnumi'] ?? ''));

    $fieldsoc = isset($_POST['fieldsoc']) ? 'Yes' : 'No';
    $fieldsof = isset($_POST['fieldsof']) ? 'Yes' : 'No';
    $fieldshw = isset($_POST['fieldshw']) ? 'Yes' : 'No';
    $fieldsel = isset($_POST['fieldsel']) ? 'Yes' : 'No';
    $fieldsmm = isset($_POST['fieldsmm']) ? 'Yes' : 'No';
    $fieldsst = isset($_POST['fieldsst']) ? 'Yes' : 'No';

    $dir = __DIR__ . '/data';
    $uploadDir = __DIR__ . '/uploads';

    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $file = $dir . '/investors.jsonl';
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
            'future_look'       => $mainif,
            'min_investment'    => $minf,
            'max_investment'    => $maxf,
            'climate_energy'    => $fieldsoc,
            'food_agriculture'  => $fieldsof,
            'health_wellbeing'  => $fieldshw,
            'everyday_living'   => $fieldsel,
            'materials_making'  => $fieldsmm,
            'smart_technology'  => $fieldsst,
            'profile_image'     => $image_name,
        ], JSON_UNESCAPED_UNICODE);

        if (file_put_contents($file, $record . PHP_EOL, FILE_APPEND | LOCK_EX)) {
            $success_message = "Thank you،Your investment has been submitted, would you like to add more?";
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
    <title>investor fill form</title>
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
            <label for="mainif" class="big-title">Please write about your interests and the idea or field you aspire to invest in</label><br>
            <input type="text" id="mainif" name="mainif" class="my-input" required>
        </div>

        <div>
            <label for="adImage">Profile or company image</label><br>
            <input type="file" id="adImage" name="adImage" accept="image/*" class="my-input">
        </div>

        <div>
            <label for="minf">Minimum investment</label><br>
            <input type="number" id="minf" name="minf" class="my-input" required>
        </div>

        <div>
            <label for="maxf">Maximum investment</label><br>
            <input type="number" id="maxf" name="maxf" class="my-input" required>
        </div>

        <div>
            <label for="pnumi">phone number</label><br>
            <input type="number" id="pnumi" name="pnumi" class="my-input" required>
        </div>

        <div>
            <label for="fieldsoc">climate & energy</label><br>
            <input type="checkbox" id="fieldsoc" name="fieldsoc" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsof">Food & agriculture</label><br>
            <input type="checkbox" id="fieldsof" name="fieldsof" class="my-checkbox">
        </div>

        <div>
            <label for="fieldshw">Health & wellbeing</label><br>
            <input type="checkbox" id="fieldshw" name="fieldshw" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsel">Everyday living</label><br>
            <input type="checkbox" id="fieldsel" name="fieldsel" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsmm">Materials & making</label><br>
            <input type="checkbox" id="fieldsmm" name="fieldsmm" class="my-checkbox">
        </div>

        <div>
            <label for="fieldsst">Smart technology</label><br>
            <input type="checkbox" id="fieldsst" name="fieldsst" class="my-checkbox">
        </div>

        <button type="submit" id="submit">Submit</button>
        </br><br>
        <button type="button" id="submit" onclick="window.location.href='index.php'">Go back to main page</button>
    </form>

</body>
</html>