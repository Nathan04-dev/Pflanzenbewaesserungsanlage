<!DOCTYPE html>
<html>
	<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PBA</title>
        <style>
        .luftfeuchtigkeit-wert {
    margin-left: -35px;
    font-size: 2rem;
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
     <span class = "luftfeuchtigkeit-wert">
       <?php
       $table = mysqli_query($conn, "SELECT pH FROM Statistiken ORDER BY ID DESC LIMIT 1"); 
   
       while($row = mysqli_fetch_array($table))
				{
            
           ?>
				<?php 
            
                  echo $row["pH"]; 
                ?> 
           
			<?php
				}
			?>

        </span>
	</body>
</html>