<?php

$weight = $_POST['weight'];
$height = $_POST['height'];

$bmi = $weight / ($height * $height);

if ($bmi < 18.5) {
$category = "Underweight";
}
elseif ($bmi < 25) {
$category = "Normal weight";
}
elseif ($bmi < 30) {
$category = "Overweight";
}
else {
$category = "Obese";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>BMI Result</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Your BMI Result</h1>

<p>Your BMI is: <b><?php echo round($bmi,2); ?></b></p>

<p>Category: <b><?php echo $category; ?></b></p>

<a href="index.html">
<button>Calculate Again</button>
</a>

</div>

</body>
</html>