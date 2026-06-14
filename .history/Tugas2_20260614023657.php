<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
    if(isset($_GET['negara'])) 
        { 
        $negara = $_GET['negara']; 
        $url = "https://restcountries.com/v3.1/name/". $negara; 
        $response = file_get_contents($url); 
        $data = json_decode($response); 
        echo "<pre>";
        print_r($data);
        echo "</pre>";
        echo "<h2>". $data[0]->name->common. "</h2>"; 
        echo "Populasi : ". number_format( $data[0]->population ) . "<br>";     
        }
?> 