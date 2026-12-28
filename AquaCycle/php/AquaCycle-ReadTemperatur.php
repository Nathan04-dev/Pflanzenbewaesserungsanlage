<!DOCTYPE html>
<html>
	<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaCycle</title>
                <style>
        .temperatur-wert {
            margin-left: -35px; /*Setzt den Text zentral.*/
            font-size: 2rem; /*Setzt die Schriftgräße.*/
        }

        </style>
	</head>
	<?php
		$hostname = "localhost";
		$username = "pba_user";
		$password = "FC0sxSDNrXXi/EHQ";	
		$dbname = "AquaCycle";
		$conn = mysqli_connect($hostname, $username, $password, $dbname);
		if (!$conn) {
			die("Verbindung abgebrochen");
		} 
	?>
	<body>
      <span class = "temperatur-wert">
          
       <?php
       $table = mysqli_query($conn, "SELECT Temperatur FROM Statistiken ORDER BY ID DESC LIMIT 1"); 
   
       while($row = mysqli_fetch_array($table))
				{
           ?>
				<?php 
                echo $row["Temperatur"]; 
                ?>°C
           
			<?php
				}
			?>
          
        </span>
	</body>
</html>