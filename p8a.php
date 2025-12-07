<?php
$file = "visitor_count.txt";

if (file_exists($file)) {
    $visitor_count = (int) file_get_contents($file);
} else {
    $visitor_count = 0;
}

$visitor_count++;
file_put_contents($file, $visitor_count);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Visitor Count</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 100px;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, .1);
        }

        p {
            font-size: 18px;
            color: blue;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Welcome to PHP Page</h2>
        <p>Page visited:
            <?php echo $visitor_count; ?> times.
        </p>
    </div>
</body>

</html>