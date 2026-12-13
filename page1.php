<?php
session_start();



if (!isset($_SESSION["username"])) {
header("Location: login.php");
exit();
}



$success_message = '';

$error_message = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$idea_title = htmlspecialchars(trim($_POST['idea_title'] ?? ''));

$short_sum = htmlspecialchars(trim($_POST['short_sum'] ?? ''));

$full_sum = htmlspecialchars(trim($_POST['full_sum'] ?? ''));

$exif = htmlspecialchars(trim($_POST['exif'] ?? ''));

$partner = htmlspecialchars(trim($_POST['partner'] ?? ''));

$pnumi = htmlspecialchars(trim($_POST['pnumi'] ?? ''));

$conf = isset($_POST['conf']) ? 'Yes' : 'No';



$dir = __DIR__ . '/data';

$uploadDir = __DIR__ . '/uploads';



if (!is_dir($dir)) mkdir($dir, 0755, true);

if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);



$file = $dir . '/ideas.jsonl';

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

'date' => date('Y-m-d H:i:s'),

'user' => $_SESSION["username"],

'idea_title' => $idea_title,

'short_summary' => $short_sum,

'full_summary' => $full_sum,

'expected_investment' => $exif,

'partner' => $partner,

'phone_number' => $pnumi,

'confirmed_ownership' => $conf,

'product_image' => $image_name,

], JSON_UNESCAPED_UNICODE );



if (file_put_contents($file, $record . PHP_EOL, FILE_APPEND | LOCK_EX)) {

$success_message = "Thank you،Your idea has been submitted, would you like to add more?";

} else {

$error_message = "Something went wrong";

}

}

}

?>

<!doctype html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>idea fill form</title>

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

<label class="big-title">It starts with your idea?</label><br>

<input type="text" id="idea-title" name="idea_title" class="my-input" required>

</div>


<div>

<label for="adImage">products you've made</label><br>

<input type="file" id="adImage" name="adImage" accept="image/*" class="my-input">

</div>


<div>

<label for="short-sum">Short idea summary</label><br>

<input type="text" id="short-sum" name="short_sum" class="my-input" required>

</div>



<div>

<label for="full-sum">Full idea summary</label><br>

<input type="text" id="full-sum" name="full_sum" class="my-input" required>

</div>



<div>

<label for="exif">Expected investment</label><br>

<input type="number" id="exif" name="exif" class="my-input" required>

</div>



<div>

<label for="partner">Expected factory or manufacturing partner </label><br>

<input type="text" id="partner" name="partner" class="my-input" required>

</div>



<div>

<label for="pnumi">phone number</label><br>

<input type="number" id="pnumi" name="pnumi" class="my-input" required>

</div>



<div>

<label for="conf-check">I confirm that I own this idea or am authorised to submit it, and that the information provided is accurate.</label><br>

<input type="checkbox" id="conf-check" name="conf" class="my-checkbox">

</div>



<button type="submit" id="submit">Submit</button></br><br>
<button type="button" id="submit" onclick="window.location.href='index.php'">Go back to main page</button>

</form>



</body>
</html> 