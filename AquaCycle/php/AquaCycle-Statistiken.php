
<!DOCTYPE html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaCycle</title>
    <link rel="stylesheet" href="../css/AquaCycle-Statistiken.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" >
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Exo+2&display=swap" rel="stylesheet">
    <script src="../js/AquaCycle-Jquery.min.js"></script>
      		<script>
             $(document).ready(function() {
				setInterval(function(){get_data()},500);
				function get_data()
				{
					jQuery.ajax({
						type:"GET",
						url: "AquaCycle-ReadTemperatur.php",
						data:"",
						beforeSend: function() {
						},
						complete: function() {
						},
						success:function(data) {
							$("temperatur").html(data);
						}
					});
				}
			});
             $(document).ready(function() {
				setInterval(function(){get_data()},500);
				function get_data()
				{
					jQuery.ajax({
						type:"GET",
						url: "AquaCycle-ReadPH.php",
						data:"",
						beforeSend: function() {
						},
						complete: function() {
						},
						success:function(data) {
							$("luftfeuchtigkeit").html(data);
						}
					});
				}
			});
              $(document).ready(function() {
				setInterval(function(){get_data()},500);
				function get_data()
				{
					jQuery.ajax({
						type:"GET",
						url: "AquaCycle-ReadBodenfeuchtigkeit.php",
						data:"",
						beforeSend: function() {
						},
						complete: function() {
						},
						success:function(data) {
							$("Bodenfeuchtigkeit").html(data);
						}
					});
				}
			});
               $(document).ready(function() {
				setInterval(function(){get_data()},500);
				function get_data()
				{
					jQuery.ajax({
						type:"GET",
						url: "AquaCycle-ReadWasserstand.php",
						data:"",
						beforeSend: function() {
						},
						complete: function() {
						},
						success:function(data) {
							$("wasserstand").html(data);
						}
					});
				}
			});
                               $(document).ready(function() {
				setInterval(function(){get_data()},500);
				function get_data()
				{
					jQuery.ajax({
						type:"GET",
						url: "PBA-Pumpe.php",
						data:"",
						beforeSend: function() {
						},
						complete: function() {
						},
						success:function(data) {
							$("pumpe").html(data);
						}
					});
				}
			});
		</script>
      <style>
      </style>
  </head>
 <body>
      <section class = "header">
          <nav>
           
              <a href="index.html">      <img src="../bilder/AquaCycle-Logo.png"></a>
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
          <h1>Statistiken</h1>
        <br>
        <a href = "../html/AquaCycle-LIVE.html" class = "hero-btn">LIVE-Überwachung</a>
          </div>
      </section>
      <section class ="AquaCycle_Statistiken">
      <h1>Statistiken</h1>
        <p>Die Statistiken der Sensoren werden von der Datenbank auf die Website geladen<br>Sensorenüberblick:</p>

      <div class="AquaCycle_Animation">
      <div class ="row">



      <div class ="AquaCycle_statistikenreihe">
      <h3>Temperatur</h3>
      <img src="../bilder/AquaCycle-Temperatur.png" alt="Temperatur" width="100" height="100" style="float: left">
      <!--Setzt für das Temperatur Bild die Breite und Länge auf 100 und auf der linken Seite des Feldes.-->



     <br>
     <span class = "temperatur-wert"><!--Setzt den Text Zentral mit einer betsiSchriftgröße-->
         <temperatur>
         </temperatur>
          </span>
          </div>
          <p></p>
         <div class ="AquaCycle_statistikenreihe">
          <h3>pH-Wert</h3>
            <img src="../bilder/AquaCycle-pHWert.png" alt="pH-Wert" width="100" height="100" style="float: left">

             <br>

            <span class = "luftfeuchtigkeit-wert">
             <luftfeuchtigkeit>
            </luftfeuchtigkeit>
            </span>
          </div>
          <p></p>
         <div class ="AquaCycle_statistikenreihe">
          <h3>Bodenfeuchtigkeit</h3>
            <img src="../bilder/AquaCycle-Bodenfeuchtigkeit.png" alt="Bodenfeuchtigkeit" width="100" height="100" style="float: left">
            <br>
            <span class = "bodenfeuchtigkeit-wert">
             <Bodenfeuchtigkeit>
             </Bodenfeuchtigkeit>
            </span>
          </div>
          <p></p>
        <div class ="AquaCycle_statistikenreihe">
          <h3>Wasserstand</h3>
            <img src="../bilder/AquaCycle-Wasserstand.png" alt="Wasserstand" width="100" height="100" style="float: left">
            <br>
            <span class = "wasserstand-wert">
                <wasserstand>
                </wasserstand>
            </span>
          </div>
        </div>
        </div>
      </section>
     <pumpe>
     </pumpe>

<script>

function reveal() {
  var reveals = document.querySelectorAll(".AquaCycle_Animation");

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
        </script>
    </body>
</html>
