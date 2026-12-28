<?php


$servername = "localhost";
$dbname = "AquaCycle";
$username = "pba_user";
$password = "FC0sxSDNrXXi/EHQ";
$api_key_value = "tPmAT5Ab3j7F9";

$api_key= $Bodenfeuchtigkeit = $Temperatur = $pH = $Wasserstand = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $api_key = test_input($_POST["api_key"]);
    if($api_key == $api_key_value) {
        $Bodenfeuchtigkeit = test_input($_POST["Bodenfeuchtigkeit"]);
        $Temperatur = test_input($_POST["Temperatur"]);
        $pH = test_input($_POST["pH"]);
        $Wasserstand = test_input($_POST["Wasserstand"]);
		
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        } 
        
        $sql = "INSERT INTO Statistiken (Bodenfeuchtigkeit, Temperatur, pH, Wasserstand)
        VALUES ('" . $Bodenfeuchtigkeit . "', '" . $Temperatur . "', '" . $pH . "', '" . $Wasserstand . "')";
        
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } 
        else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    
        $conn->close();
    }
    else {
        echo "Wrong API Key provided.";
    }

}
else {
    echo "No data posted with HTTP POST.";
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}