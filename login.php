<?php
session_start();
require_once("./pageHost/db.php");
if($pdo==true){
    if (isset($_POST['submit'])) {                 # code...
        if (!empty($_POST['nom']) and !empty($_POST['password'])) {
            
            # code...
            # code...
            $pseudo=htmlspecialchars($_POST['nom']);
            $mdp=sha1($_POST['password']);               
            $recupuser = $pdo->prepare('SELECT * FROM connexion WHERE nom = ? AND password = ?' );
            $recupuser->execute(array($pseudo,$mdp));
                            
            if ($recupuser->rowCount()>0) {
                # code...
                $_SESSION['nom']= $pseudo;
                $_SESSION['password']= $mdp;
                $_SESSION['id']= $recupuser->fetch()['id'];
                header("location: ./admin/index.php");
                exit;
            }else {
                # code...
                $error[]='Username ou mot de passe incorrect';
             

            }
            
        }else{
            $error[]='Verifier les champs';
           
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
    <title>Fode-login</title>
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
                        FODE-CONNEXION
                    </h2>
                    
                </div>

                <a href="./inscription.php" class="container">créer un compte</a>
                
                <form action="" class="container" method="post">
                <?php 
                    if (isset($error)) {
                        # code...
                        foreach ($error as $error) {
                            # code...
                            echo'<span class="error-msg">'.$error.'</span>';
                        }
                    }
                ?>
                    <div class="content">
                        <input type="text" placeholder="Username" name="nom">
                        <ion-icon name="mail-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="password" placeholder="Mot de passe" name="password">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="submit" name="submit" value="Se connecter">
                    </div>
                </form>
                
        </div>
        <div class="images">
            <img src="./pageHost/images/beau-resultat-grand-vieil-arbre-epais-poussant-dans-foret.jpg" alt="">
            <p>FODE-CONNEXION</p>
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
</body>
</html>