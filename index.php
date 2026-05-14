<?php
session_start();
if(isset($_SESSION['visitors'])){
    $_SESSION['visitors']++;
}else {
    # code...
    $_SESSION['visitors']=1;
}
require_once("./pageHost/db.php");
if (isset($_POST['abonner'])) {
    # code...
    $nom=$_POST['nom'];
    $email=$_POST['email'];
    $date=date('y-m-d');
    $sql=$pdo->prepare("INSERT INTO abonne (nom,email,date) VALUES (?,?,?)");
    $sql->execute([$nom,$email,$date]);
    
    header("location:index.php");
    echo"<script>alert('Enregistrement réussi: FODE vous remercie')</script>";
}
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
            <li><a href="#" onclick="openLoginForm()"><ion-icon name="call-outline"></ion-icon> Contact</a></li>
            <li><a href="./login.php" class="primary-btn"><ion-icon name="log-in-outline"></ion-icon><i class="bx bx-login"></i>Login</a></li>
        </ul>
        <div class="toogle_menu">

        </div>
    </header>
    <!-- <div id="loader">
        <img src="./pageHost/images/icon.jpg" alt="Chargement...">
    </div> -->

    <!-- Le reste de votre contenu HTML -->
    <script>
    document.addEventListener("DOMContentLoaded", function(event) {
        var loader = document.getElementById("loader");
        setTimeout(function() {
            loader.style.display = "none";
        }, 3000); // Définissez ici la durée de l'animation en millisecondes
    });
    </script>
    <!-- =========================Traitement Accueil============================ -->
    <section id="home">
        <div class="item">
                <img src="./pageHost/images/vue-aerienne-foret-epaisse-beaux-arbres-verdure.jpg" alt="">
                <div class="texte">
                    <span>
                        <img src="./pageHost/images/logo.jpg" alt=""> 
                        <p>Bienvenue sur le site web officiel de FRONT OPERATIONNEL DES DEFENSEURS DES ECOSYSTEMES ECOLOGIQUES , une ONG engagée dans la préservation de l'environnement et plus particulièrement dans le reboisement.
                        Nous sommes déterminés à faire une différence positive en luttant contre la déforestation et en favorisant la régénération des écosystèmes forestiers.
                        </p>
                    </span>
                </div>
        </div>
        
    </section>
    
    <section class="book">
        <div class="container flex_space">
            <div class="text">
                <h1><span>S'</span>enregistrer</h1>
            </div>
            <div class="form">
                <form action="" method="post" class="grid">
                    <input type="date" name="date" placeholder="Date">
                    <input type="text" name="nom" placeholder="Nom">
                    <input type="email" name="email" placeholder="Email">
                    <input type="submit" name="abonner" value="Enregistrement">
                </form>
            </div>
        </div>
    </section>
    <section class="mission container">
        <div class="all container">
            <div class="text">
                <h1>FODE</h1>
            </div>
            <div class="content">
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Proposer des stratégies en matière d’environnement pour assurer un développement durable aux communautés riveraines des aires protégés en République Démocratique du Congo, tel que l’agroforesterie, l’amélioration des méthodes culturales, et la protection du sol.
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Identifier les problèmes liés à l’environnement dans le milieu et chercher des pistes de solution.
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Promouvoir le développement durable tout en assurant la gestion rationnelle des ressources naturelles.                    
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Sensibilisation, éducation et recherche environnementales pour aider les communautés rurales à adhérer à la protection des écosystèmes.
                    </div>
                </div>

            </div>
            <h2><a href="./Qui Sommes-nous.php">Découvrez notre historique </a></h2>
        </div>
    </section>
    <section class="contact">
        <div class="contact-content">
            <div class="close">
                <ion-icon name="close-outline" class="closed" onclick="closeLoginForm()"></ion-icon>
            </div>
            <div class="content">
                <p>FRONT OPERATIONNEL DES DEFENSEURS DES ECOSYSTEMES ECOLOGIQUES</p>
                <P>Envoyez-nous un message pour toutes questions ou directives en ce qui concerne notre organisation </P>
            </div>
            <div class="formulaire">
                <form action="" method="post">
                    <div class="boite">
                        <label for="">Nom</label>
                        <input type="text" name="Nom" required>
                    </div>
                    <div class="boite">
                        <label for="">Prénom</label>
                        <input type="text" name="Prenom" required>
                    </div>
                    <div class="boite">
                        <label for="">Email</label>
                        <input type="email" name="Email" required>
                    </div>
                    <div class="boite">
                        <label for="">Numéro de téléphone</label>
                        <input type="tel" required>
                    </div>
                    <div class="boite">
                        <label for="">Message</label>
                        <textarea name="Message" id="" cols="30" rows="10"></textarea>
                    </div>
                    <div class="boite">
                        <input type="submit" name="mail" value="Envoyer">
                    </div>
                </form>
            </div>
        </div>
    </section>
    <div id="cookie-banner">
        <p>Notre site utilise des cookies. Acceptez-vous leur utilisation?</p>
        <button id="accept-btn">Oui</button>
        <button id="decline-btn">Non</button>
    </div>
    <footer>
    
        <div class="container grid">
            <div class="box">
                <img src="./pageHost/images/logo.jpg" alt="">
                <p>Bienvenue sur le site web officiel de FRONT OPERATIONNEL DES DEFENSEURS DES ECOSYSTEMES ECOLOGIQUES , une ONG engagée dans la préservation de l'environnement et plus particulièrement dans le reboisement.
                    Nous sommes déterminés à faire une différence positive en luttant contre la déforestation et en favorisant la régénération des écosystèmes forestiers.
                </p>
                <div class="icon">
                    <?php 
                    $stmt = $pdo->prepare("SELECT * FROM liens WHERE id=1");
                    $stmt->execute();
                    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($articles as $article) {
                        # code...
                        echo'<a href="'.$article['valeurs'].'"><ion-icon name="logo-facebook"></ion-icon></a>';
                    }
                    ?>
                    <?php 
                    $stmt = $pdo->prepare("SELECT * FROM liens WHERE id=2");
                    $stmt->execute();
                    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($articles as $article) {
                        # code...
                        echo'<a href="'.$article['valeurs'].'"><ion-icon name="logo-whatsapp"></ion-icon></a>';
                    }
                    ?>
                    
                    
                </div>
            </div>
            <div class="box">
                <h2>A découvrir</h2>
                <ul>
                    <a href="../Pages/evenement.php">Evenements</a>
                    <a href="./blog.php">Blog</a>
                    <a href="./planteurs.php">Planteurs</a>
                    <a href="./charbonnier.php">Charbonniers</a>
                    <a href="./videos.php">Video</a>
                    <a href="./Qui Sommes-nous.php">A propos</a>
                </ul>
            </div>
            <div class="box idbox">
                <h2>Contactez-nous</h2>
                <div class="foot1">
                    <i class="bx bxs-location-plus"></i>
                    <label> Goma-RDC</label>
                </div>
                <div class="foot1">
                    <ion-icon name="call-outline"></ion-icon>
                    <?php 
                    $stmt = $pdo->prepare("SELECT * FROM liens WHERE id=4");
                    $stmt->execute();
                    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($articles as $article) {
                        # code...
                        echo'<label>'.$article['valeurs'].'</label>';
                    }
                    ?>
                    
                </div>
                <div class="foot1">
                    <ion-icon name="mail-outline"></ion-icon>
                    <?php 
                    $stmt = $pdo->prepare("SELECT * FROM liens WHERE id=3");
                    $stmt->execute();
                    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($articles as $article) {
                        # code...
                        echo'<label>'.$article['valeurs'].'</label>';
                    }
                    ?>
                   
                    
                </div>
            </div>
        </div>
        
        </div>
    </footer>
    <div class="date">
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
    <script>
        document.getElementById("accept-btn").addEventListener("click",function(){
            setCookie("cookie_accepted",true,365);
            hideCookieBanner();
        });
        document.getElementById("decline-btn").addEventListener("click",function(){
            setCookie("cookie_accepted",false,365);
            hideCookieBanner();
        });
        function setCookie(name,value,days){
            var expires="";
            if(days){
                var date = new Date();
                date.setTime(date.getTime()+(days*24*60*60*1000));
                expires="; expires="+date.toUTCString();
            }
            document.cookie=name+"="+(value|| "")+expires+";path=/";
        }
        function hideCookieBanner(){
            document.getElementById("cookie-banner").style.display="none";
        }
    </script>

    <!-- ================================les icones============================== -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="./menu.js"></script>
    <script src="./date.js"></script>
</body>
</html>