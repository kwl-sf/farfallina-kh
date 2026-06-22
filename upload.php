<?php

$dataFile = "data.json";

if (!file_exists($dataFile)) {
    file_put_contents($dataFile, "[]");
}

$data = json_decode(file_get_contents($dataFile), true);

if (!is_array($data)) {
    $data = [];
}

$file = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$caption = $_POST['caption'];
$category = $_POST['category'];
$location = $_POST['location'];

move_uploaded_file($tmp, "uploads/" . $file);

$newPost = [
    "id" => time(),
    "image" => $file,
    "caption" => $caption,
    "category" => $category,
    "location" => $location,
    "date" => date("Y-m-d")
];

$data[] = $newPost;

file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));

header("Location: index.php");
exit;
?>