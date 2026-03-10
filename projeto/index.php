<?php
$title = "Hello Word!"; 
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $title; ?></title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1> Veja a data de hoje abaixo:</h1>

<p> Esta é uma página com PHP!
    Geovanna fez alterações nesta página.
</p>

<?php
echo "<p>Você está vivendo este dia: " . date("d/m/Y H:i:s") . "</p>";
?>

<script src="js/script.js"></script>

</body>
</html>
