<!DOCTYPE html>
<html>
    <head>
   <meta charset = "UTF-8">
   <title>RESEARCHE CONSULTANT</title>
<style>
table{
border-collapse : collapse;
margin-top : 20px;
width: 80%;
}

table,th,td{
border : 1px solid black;
padding : 8px;

}
th {
background-color:rgb(226, 146, 146);

}


</style>
    </head>

    <body>
<h2>LOOK FOR A CONSULTANT</h2>

<form method ="post" action="search.php">
<label for="nom">Nom du consultant</label>
<input type = "text" id="nom" name="nom" required>
<button type="submit">search</button>
    <button type="button" onclick="window.location.href='insertConsultant.php'">Add Consultant</button>

</form>  

<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

$nom = $_POST["nom"];
//connexion a la base de donne

$connexion = new mysqli("localhost","root","","sbs1");

if($connexion -> connect_error){
die("erreur de connexion ".$connexion -> connect_error);

}

//la recherche d'un consultant grace a son nom

$sql ="SELECT
            consultant.ConsName,
            consultant.ConsLevel,
            consultant.ConsDOB,
            
            mission.missName,
            mission.datedeb,
            mission.datefin,

            client.ClientName,
            module.modName

            FROM consultant
            JOIN mission ON consultant.missId = mission.missId
            JOIN client ON mission.ClientId   = client.ClientId
            JOIN module ON mission.ModId      = module.ModId
            Where consultant.ConsName = '$nom'";

            //afficher le resultats
            
$resultat = $connexion->query($sql);

   if($resultat->num_rows > 0){

    echo "<h3>information sur le consultant</h3>";
    while($row = $resultat->fetch_assoc()){
    echo "<p>NOM                 : ".htmlspecialchars($row['ConsName'])."</p>";
    echo "<p>NIVEAU DU CONSULTANT: ".htmlspecialchars($row['ConsLevel'])."</p>";
    echo "<p>DATE DE NAISSANCE   : ".htmlspecialchars($row['ConsDOB'])."</p>";
    echo "<p>NOM DE LA MISSION   : ".htmlspecialchars($row['missName'])."</p>";
    echo "<p>DATE DE LANCEMENT   : ".htmlspecialchars($row['datedeb'])."</p>";
    echo "<p>DATE DE FIN         : ".htmlspecialchars($row['datefin'])."</p>";
    echo "<p>NOM DU CLIENT       : ".htmlspecialchars($row['ClientName'])."</p>";
     echo "<p>MODULE             : ".htmlspecialchars($row['modName'])."</p>";
    }
   }
   else {
        echo "<p>Aucun consultant trouvé avec ce nom.</p>";
    }
    $connexion->close();

}













?>

    </body>



</html>