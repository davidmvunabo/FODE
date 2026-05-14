<?php
require_once("./pageHost/db.php");
if (isset($_POST['mail'])) {
    # code...
    $nom=$_POST['Nom'];
    $prenom=$_POST['Prenom'];
    $message=$_POST['Message'];
    $email=$_POST['Email'];
    $date=date('y-m-d');
    $sql=$pdo->prepare("INSERT INTO messagerie (nom,prenom,email,message,date) VALUES (?,?,?,?,?)");
    $sql->execute([$nom,$prenom,$email,$message,$date]);
    
    header("location:index.php");
    echo"<script>alert('Message envoyer')</script>";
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
    <title>Fode-Accueil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.css" integrity="sha512-UTNP5BXLIptsaj5WdKFrkFov94lDx+eBvbKyoe1YAfjeRPC+gT5kyZ10kOHCfNZqEui1sxmqvodNUx3KbuYI/A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
</head>
<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js" integrity="sha512-gY25nC63ddE0LcLPhxUJGFxa2GoIyA5FLym4UJqHDEMHjp8RET6Zn/SHo1sltt3WuVtqfyxECP38/daUc/WVEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <header >
        <div class="logo">
            FODE-<span>RDC</span>
        </div>
        <ul class="menu">
            <li><a href="./index.php"><ion-icon name="home-outline"></ion-icon> Accueil </a></li>
            <li><a href="Qui Sommes-nous.php"><ion-icon name="help-outline"></ion-icon>Qui Sommes-nous?</a></li>
            <li><a href="blog.php"><ion-icon name="create-outline"></ion-icon>Blog</a></li>
            <li><a href="./contact.php"><ion-icon name="call-outline"></ion-icon> Contact</a></li>
            <li><a href="./login.php" class="primary-btn"><ion-icon name="log-in-outline"></ion-icon><i class="bx bx-login"></i>Login</a></li>
        </ul>
        <div class="toogle_menu">

        </div>
    </header>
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
                        FODE-CONTACT
                    </h2>
                    <p>
                        FODE est heureux de récevoir en temps réel votre message et dès que possible, une suite vous sera envoyer depuis votre mail
                    </p>
                </div>
                <form action="" class="container" method="post">
                    <div class="content">
                        <input type="text" name="Nom" placeholder="Nom" required>
                        <ion-icon name="person-circle-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="text" name="Prenom" placeholder="Prénom" required>
                        <ion-icon name="person-circle-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <input type="email" name="Email" placeholder="Email" required>
                        <ion-icon name="mail-outline"></ion-icon>
                    </div>
                    <div class="content">
                        <textarea name="Message" id="" cols="30" rows="10" placeholder="Votre text..." required></textarea>
                    </div>
                    <div class="content">
                        <input type="submit" name="mail" value="Envoyer">
                    </div>
                </form>
           
        </div>
        <div class="images">
            <img src="./pageHost/images/beau-resultat-grand-vieil-arbre-epais-poussant-dans-foret.jpg" alt="">
            <p>FODE-CONTACT</p>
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