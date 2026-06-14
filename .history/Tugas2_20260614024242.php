<form method="GET"> 
    <input type="text" name="negara" placeholder="Nama Negara"> 
    <button>Cari</button> 
</form> 
 
<?php 
    if(isset($_GET['negara'])) 
        { 
        $negara = $_GET['negara']; 
        $url = "https://restcountries.francocarballar.com/api/v1/name/Indonesia". $negara; 
        $response = file_get_contents($url); 
        $data = json_decode($response); 
        echo "Populasi : ". number_format( $data[0]->population ) . "<br>";     
        }
?> 