
<?php
$servername = "localhost";
$username = "pba_user";
$password = "FC0sxSDNrXXi/EHQ";	
$dbname = "AquaCycle";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$sql = "SELECT id, Bodenfeuchtigkeit, Temperatur, pH, Wasserstand, Uhrzeit FROM Statistiken order by Uhrzeit desc limit 9";

$result = $conn->query($sql);

while ($data = $result->fetch_assoc()){
    $sensor_data[] = $data;
}

$readings_time = array_column($sensor_data, 'Uhrzeit');


$Temperatur = json_encode(array_reverse(array_column($sensor_data, 'Temperatur')), JSON_NUMERIC_CHECK);
$pH = json_encode(array_reverse(array_column($sensor_data, 'pH')), JSON_NUMERIC_CHECK);
$Bodenfeuchtigkeit = json_encode(array_reverse(array_column($sensor_data, 'Bodenfeuchtigkeit')), JSON_NUMERIC_CHECK);
$Wasserstand = json_encode(array_reverse(array_column($sensor_data, 'Wasserstand')), JSON_NUMERIC_CHECK);
$uhrzeit = json_encode(array_reverse($readings_time), JSON_NUMERIC_CHECK);

$result->free();
$conn->close();
?>

<!DOCTYPE html>
<html>
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>AquaCycle</title>
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <link rel="stylesheet" href="../css/AquaCycle-Diagramm.css">
              <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Exo+2&display=swap" rel="stylesheet">
        	<script src="../js/AquaCycle-jquery.min.js"></script>
    </head>
  <body>
      <section class = "header">
          <nav>
             <img src="../bilder/AquaCycle-Logo.png">
              <div class = "nav-links">
              <ul> 
                  <li><a href="../html/AquaCycle-Home.html">HOME</a></li>
                  <li><a href="AquaCycle-Statistiken.php">STATISTIKEN</a></li>
                  <li><a href="AquaCycle-Diagramm.php">DIAGRAMM</a></li>
                  <li><a href="../html/AquaCycle-LIVE.html">LIVE</a></li>
                  </ul>
              </div>
          </nav> 
          <div class ="text-box">
          <h1>Diagramm</h1>
        <br>
        <a href = "../html/AquaCycle-LIVE.html" class = "hero-btn">LIVE-Überwachung</a>
          </div>
      </section>
    <section class ="course">
      <h1>Diagramme</h1>
        <p>Die Veränderungen der Temperaturen, pH, Bodenfeuchtigkeit und des Wasserebehälters<br>Übersicht:</p>
        <div class = "reveal">
      <div class ="row1">
          <div class ="course-col">
                <h3>Temperatur</h3>
              <div class="row1_diagramme"> 
                  <div id="chart-temperatur" class="container"></div>
              </div>

          </div>
          <p></p>
          <div class ="course-col">
                <h3>pH</h3>
             <div class="row2_diagramme"> 
                 <div id="chart-pH" class="container"></div>  
              </div>
                      
          </div>
            </div>
       <div class ="row2">
       <div class ="course-col">
             <h3>Bodenfeuchtigkeit</h3>
          <div class="row1_diagramme"> 
              <div id="chart-bodenfeuchtigkeit" class="container"></div>    
           </div>
                      
          </div>
           <p></p>
       <div class ="course-col">
             <h3>Wasserstand</h3>
           <div class="row2_diagramme"> 
               <div id="chart-wasserstand" class="container"></div>
           </div>    
                      
          </div>
            </div>
 </div>
      </section>
      
            <script> 
          function reveal() {
  var reveals = document.querySelectorAll(".reveal");

  for (var i = 0; i < reveals.length; i++) {
    var windowHeight = window.innerHeight;
    var elementTop = reveals[i].getBoundingClientRect().top;
    var elementVisible = 150;

    if (elementTop < windowHeight - elementVisible) {
      reveals[i].classList.add("active");
    } else {
      reveals[i].classList.remove("active");
    }
  }
}

window.addEventListener("scroll", reveal);
                
var Temperatur = <?php echo $Temperatur; ?>;
var pH = <?php echo $pH; ?>;
var Bodenfeuchtigkeit = <?php echo $Bodenfeuchtigkeit; ?>;
var Wasserstand = <?php echo $Wasserstand; ?>;

var uhrzeit = <?php echo $uhrzeit; ?>;


var chartT = new Highcharts.Chart({
  chart:{ renderTo : 'chart-temperatur' }, 
    title: { text: '' },//Gibt dem Diagramm eine ID
  series: [{
    showInLegend: false,  //Ob eine Legende im Diagramm angezeigt werden soll.
    data: Temperatur //Sagt das dass Diagramm über die Messwerte des Temperatursensor sind.
  }],
  plotOptions: {
    line: { animation: false, //Aktiviert oder deaktiviert die Animation, wenn das Diagramm angezeigt wird.
      dataLabels: { enabled: true } //Optionen für die Reihendatenbeschriftungen, die neben jedem Datenpunkt angezeigt werden.
    },
    series: { color: '#FFB679' } //Farbe der Linie im Diagramm
  },
  xAxis: { 
    type: 'uhrzeit', 
    categories: uhrzeit
    //Setzt das datum und die uhrzeit der Tabelle in die X-Achse der Tabelle 
  },
  credits: { enabled: false } //damit kein Credit Label unten rechts beim Diagramm hinzugefügt wird
});

                
               
var chartH = new Highcharts.Chart({
  chart:{ renderTo:'chart-pH' },
  title: { text: '' },
  series: [{
    showInLegend: false,
    data: pH
  }],
  plotOptions: {
    line: { animation: false,
      dataLabels: { enabled: true }
    },
         series: { color: '#00B9FF' }
  },
  xAxis: {
    type: 'datetime',
    categories: uhrzeit
  },
  yAxis: {
    title: { text: '' }
  },
  credits: { enabled: false }
});


var chartP = new Highcharts.Chart({
  chart:{ renderTo:'chart-bodenfeuchtigkeit' },
  title: { text: '' },
  series: [{
    showInLegend: false,
    data: Bodenfeuchtigkeit
  }],
  plotOptions: {
    line: { animation: false,
      dataLabels: { enabled: true }
    },
    series: { color: '#913D00' }
  },
  xAxis: {
    type: 'datetime',
    categories: uhrzeit
  },
  yAxis: {
    title: { text: '' }
  },
  credits: { enabled: false }
});
var chartL = new Highcharts.Chart({
  chart:{ renderTo:'chart-wasserstand' },
  title: { text: '' },
  series: [{
    showInLegend: false,
    data: Wasserstand
  }],
  plotOptions: {
    line: { animation: false,
      dataLabels: { enabled: true }
    },
    series: { color: '#006791' }
  },
  xAxis: {
    type: 'datetime',
    categories: uhrzeit
  },
  yAxis: {
    title: { text: '' }
  },
  credits: { enabled: false }
});
                
</script>
</body>
</html>