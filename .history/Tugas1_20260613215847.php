<?php
$url="https://jsonplaceholder.typicode.com/posts";
$response=file_get_contents($url);
$posts=json_decode($response);
for($i=0; $i<20; $i++)
    {
        echo"<h3>" . $posts[$i]->title . "</h3>";
        echo"ID : " . $posts[$i]->id . "<br>";
        echo $posts[$i]->body . "<br><br>";
    }
?>