<?php 
require_once("./pageHost/db.php");
if ($_SERVER['REQUEST_METHOD']=='POST') {
    # code...
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $email=$_POST['email'];
    
    $subject="Front Operation de defenseurs des ecosystemes ecologiques";
    $message="Bonjour ".$prenom.", FODE vous remercie pour votre abonnement. \n Vous recevrez en temps reel nos informations et nos offres. \n \n Cordialement.";
    $headers='From:info@fode-rdc.com'."\r\n".'Reply-To:info@fode-rdc.com'."\r\n".'X-Mailer:PHP/'.phpversion();
  
    $date=date('y-m-d');
    $sql=$pdo->prepare("INSERT INTO abonne (nom,email,date) VALUES (?,?,?)");
    $sql->execute([$nom,$email,$date]);
    
    
    echo'<div class="Loader" id="loader">';
    echo'<p>Abonnement réussi</p>';
    echo'<p>Visitez <a href="https://www.fode-rdc.com">notre site web</a></p>';
    echo'</div>';
    mail($email,$subject,$message,$headers);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="./pageHost/images/icon.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="abonnement.css">
    <title>Abonnement-fode</title>
</head>
<body>
    
    <div class="formulaire">
        <p>Abonnez-vous pour ne rien rater</p>
        <div class="img">
            <img src="./logo.jpg" alt="Fode-logo">
        </div>
        <div class="form">
            
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post">
                <input type="text" name="nom" placeholder="Votre nom..." required>
                <input type="text" name="prenom" placeholder="Votre Prenom..."required>
                <input type="email" name="email" placeholder="Votre email..."required>
                <input type="submit" name="abonner" class="button" value="S'abonner">
            </form>
        </div>
        
    </div>
    <div class="date2">
        <p>&copy;Copyright.Fode@<a id="annee"></a>.Tout_droits_réservés</p>
    </div>
</body>
<script>
    const date= new Date();
    const year = date.getFullYear();
    const anneeDiv= document.getElementById("annee");
    anneeDiv.textContent=year;
    function blockcharg() {
        event.preventDefault();
    }
    
</script>
</html>