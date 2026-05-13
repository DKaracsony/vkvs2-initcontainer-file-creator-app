<?php

$appTitle = getenv("APP_TITLE") ?: "Init File App";
$dataFile = getenv("DATA_FILE") ?: "/app/data/message.txt";

if (!is_dir(dirname($dataFile))) {
    mkdir(dirname($dataFile), 0777, true);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $text = trim($_POST["message"]);

    if ($text !== "") {

        file_put_contents(
            $dataFile,
            $text . "\n",
            FILE_APPEND
        );

        $message = "Message saved.";
    }
}

$content = "";

if (file_exists($dataFile)) {
    $content = file_get_contents($dataFile);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $appTitle; ?></title>
</head>
<body>

<h1><?php echo $appTitle; ?></h1>

<p>InitContainer creates the message file during startup.</p>

<p><?php echo $message; ?></p>

<form method="POST">

    <input type="text" name="message">

    <button type="submit">Save</button>

</form>

<h2>Saved Messages</h2>

<pre><?php echo $content; ?></pre>

</body>
</html>