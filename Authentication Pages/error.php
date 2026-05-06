<?php
include "db.php";
$error_code = isset($_GET['code']) ? intval($_GET['code']) : 404;

switch ($error_code) {
    case 403:
        $error_message = "Access Denied";
        break;
    case 404:
    default:
        $error_message = "Page Not Found";
        break;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Error <?php echo $error_code; ?></title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <h1>Error <?php echo $error_code; ?></h1>
    <p><?php echo $error_message; ?></p>
    <a href="index.php">Go to Home</a>
</body>
</html>
