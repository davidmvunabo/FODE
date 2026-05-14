<?php
session_start();
require_once("./pageHost/db.php");
if($pdo==true){
    if (isset($_POST['send'])) {

        
      
        if ($_POST['cartenum']=="2024FO1845" AND $_POST['cartepass']=="fode@@20244608") {
                        # code...
            if (!empty($_POST['nom']) and !empty($_POST['prenom']) and !empty($_POST['password']) and !empty($_POST['passconf'])) {
                if ($_POST['password']==$_POST['passconf']) {
                                # code...
                                # code...
                    $pseudo=htmlspecialchars($_POST['nom']);
                    $prenom=$_POST['prenom'];
                    $email=$_POST['email'];
                    $mdp=sha1($_POST['password']);
                    
                    $insertUser= $pdo->prepare('INSERT INTO connexion(nom,prenom,email, password) VALUES (?,?,?,?)');
                    $insertUser->execute(array($pseudo,$prenom,$email,$mdp));
                            
                    $recupuser = $pdo->prepare('SELECT * FROM connexion WHERE nom = ? AND password = ?' );
                    $recupuser->execute(array($pseudo,$mdp));
                    # code...
                    $to=$email;
                    $subject="Front Operationnel de defenseurs des ecosystemes ecologiques";
                    $message="Bonjour votre nom utilisateur est ".$pseudo. "\n et votre mot de passe :  ".$mdp."\n  Gardez les coordonnees en lieu sur";
                    $headers='From:fode@foderdc.com'."\r\n".'Reply-To:fode@foderdc.com'."\r\n".'X-Mailer:PHP/'.phpversion();
                    mail($to,$subject,$message,$headers);      
                    if ($recupuser->rowCount()>0) {
                                    # code...
                        $_SESSION['nom']= $pseudo;
                        $_SESSION['password']= $mdp;
                        $_SESSION['id']= $recupuser->fetch()['id'];
                    }
                    header("location:./login.php");
                }else{
                    $error[]='le mot de passe doit etre le meme pour les deux champs';
                    

                }
                            
            }else {
                $error[]='veuillez completer tout les champs';
                            # code...
              
            }
        }else{
            $error[]='verifier les informations sur la carte';

        }
    }

                
}else {
    # code...
    echo " echec de connexion aux serveurs";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="./pageHost/images/icon.jpg">
    <link rel="stylesheet" href="./index.css">
    <link rel="stylesheet" href="./contact.css">
    <link rel="stylesheet" href="./admin/assets/css/edition.css">
    <title>Fode-inscription</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.css" integrity="sha512-UTNP5BXLIptsaj5WdKFrkFov94lDx+eBvbKyoe1YAfjeRPC+gT5kyZ10kOHCfNZqEui1sxmqvodNUx3KbuYI/A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
</head>
<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js" integrity="sha512-gY25nC63ddE0LcLPhxUJGFxa2GoIyA5FLym4UJqHDEMHjp8RET6Zn/SHo1sltt3WuVtqfyxECP38/daUc/WVEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <div id="loader">
        <img src="./pageHost/images/icon.jpg" alt="Chargement...">
    </div>

    <!-- Le reste de votre contenu HTML -->
    <script>
    document.addEventListener("DOMContentLoaded", function(event) {
        var loader = document.getElementById("loader");
        setTimeout(function() {
            loader.style.display = "none";
        }, 3000); // Définissez ici la durée de l'animation en millisecondes
    });
    </script>
    <!-- =========================Traitement contact============================ -->
    <div class="contact-form container">
        <div class="form ">
           
                <div class="message">
                    <h2>
                        FODE-INSCRIPTION
                    </h2>
                    
                </div>
                <form action="" class="container" method="post">
                <?php 
                    if (isset($error)) {
                        # code...
                        foreach ($error as $errors) {
                            # code...
                            echo'<span class="error-msg" style="padding:20px; width:100%; background:#c74b4b;color:#fff;font-size:14px;margin-bottom:10px;border-radius:8px">'.$errors.'</span>';
                        }
                    }
                ?>
                    
                    <div class="content">
                        <input type="text" placeholder="Username" name="nom" required>
                        <ion-icon name="person-circle-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="text" placeholder="Prenom" name="prenom" required>
                        <ion-icon name="person-circle-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="email" placeholder="Email" name="email" required>
                        <ion-icon name="mail-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="password" id="error" placeholder="Définir le Mot de passe" name="password" required >
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="password" id="error" placeholder="Confirmer le Mot de passe" name="passconf" required >
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="text"  placeholder="Numero de la carte 003" name="cartenum" required >
                        <ion-icon name="card-outline"></ion-icon>
                    </div>
                  
                    <div class="content">
                        <input type="text" placeholder=" Mot de passe de la carte 003" name="cartepass" required >
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="submit" value="S'inscrire " name="insc">
                    </div>
                </form>
                
        </div>
        <div class="images">
            <img src="./pageHost/images/beau-resultat-grand-vieil-arbre-epais-poussant-dans-foret.jpg" alt="">
            <p>FODE-INSCRIPTION</p>
        </div>
    </div>
    
    <div class="date2">
        <p>&copy;Copyright.Fode@<a id="annee"></a>.Tout_droits_réservés</p>
    </div>
    <!-- ==============SHOW CONTACT==================== -->
    <script>
        function openLoginForm(){
            document.body.classList.add("showLoginForm")
        }
        function closeLoginForm(){
            document.body.classList.remove("showLoginForm")
        }
    </script>

    <!-- ================================les icones============================== -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="./menu.js"></script>
    <script src="./date.js"></script>
    <script src="../Pages/admin/assets/js/images3.js"></script>
</body>
</html>