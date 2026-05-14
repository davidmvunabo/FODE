<?php 
require_once("./pageHost/db.php");
if (isset($_POST['abonner'])) {
    # code...
    $nom=$_POST['nom'];
    $email=$_POST['email'];
    $date=date('y-m-d');
    $sql=$pdo->prepare("INSERT INTO abonne (nom,email,date) VALUES (?,?,?)");
    $sql->execute([$nom,$email,$date]);
    
    header("location:blog.php");
    echo"<script>alert('Enregistrement réussi: FODE vous remercie')</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="./pageHost/images/icon.jpg">
    <link rel="stylesheet" href="./index.css">
    <link rel="stylesheet" href="./blog.css">
    <title>Fode-Blog</title>
    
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
    <!-- =========================Traitement Accueil============================ -->
    
    <div class="logos">
        <img src="./pageHost/images/vue-aerienne-foret-epaisse-beaux-arbres-verdure.jpg" alt="">
        <div class="content">
            <p>FRONT OPERATIONNEL DES DEFENSEURS DES ECOSYSTEMES ECOLOGIQUES</p>
            <P><a href="">F.O.D.E | Blog</a></P>
        </div>
    </div>
    <div class="blog container">
        <div class="left">
            <h1>FODE-Forums</h1>
            <div class="page" id="container">
                <?php 
                $stmt=$pdo->prepare("SELECT * FROM evenement");
                $stmt->execute();
                $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($articles as $article) {
                    # code...
                    echo'<div class="content">';
                    echo'<img src="./pageHost/videos/'.$article['image'].'" alt="">';
                    echo'<div class="text">';
                    echo'   <h2><span>Thème: </span>'.$article['titre'].'</h2>';
                     echo'   <a href="./evenement.php">Evenement</a>';
                    echo'</div>';
                echo'</div>';
                }
                    
                
                ?>
                <?php 
                $stmt=$pdo->prepare("SELECT * FROM charbonnier");
                $stmt->execute();
                $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($articles as $article) {
                    # code...
                    echo'<div class="content">';
                    echo'<img src="./pageHost/videos/'.$article['image'].'" alt="">';
                    echo'<div class="text">';
                    echo'   <h2><span>Thème: </span>'.$article['titre'].'</h2>';
                     echo'   <a href="./charbonnier.php">Charbonnier</a>';
                    echo'</div>';
                echo'</div>';
                }
                    
                
                ?>
                <?php 
                $stmt=$pdo->prepare("SELECT * FROM planteurs");
                $stmt->execute();
                $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($articles as $article) {
                    # code...
                    echo'<div class="content">';
                    echo'<img src="./pageHost/videos/'.$article['image'].'" alt="">';
                    echo'<div class="text">';
                    echo'   <h2><span>Thème: </span>'.$article['titre'].'</h2>';
                     echo'   <a href="./planteurs.php">Planteurs</a>';
                    echo'</div>';
                echo'</div>';
                }
                    
                
                ?>
                
            </div>
            <div id="pagination">
               
            </div>
            
        </div>
        <div class="rights">
            <div class="right">
                <h2>Menu</h2>
                <div class="page">
                    <div class="content">
                        <ion-icon name="albums-outline"></ion-icon>
                        <a href="./evenement.php">Evenement</a>
                    </div>
                    <div class="content">
                        <ion-icon name="albums-outline"></ion-icon>
                        <a href="./charbonnier.php">charbonniers</a>
                    </div>
                    <div class="content">
                        <ion-icon name="albums-outline"></ion-icon>
                        <a href="./planteurs.php">Planteurs</a>
                    </div>
                    <div class="content">
                        <ion-icon name="albums-outline"></ion-icon>
                        <a href="./videos.php">Videos</a>
                    </div>
                </div>
            </div>
            <div class="Gallery ">
                <h2>FODE-GALLERY</h2>
                <div class="owl-carousel owl-theme">
                    <?php 
                    $stmt = $pdo->prepare("SELECT * FROM gallery");
                    $stmt->execute();
                    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($articles as $article) {
                        # code...
                        $image=$article['images'];
                        echo'<div class="item">';
                        echo'<h2><img src="./pageHost/gallery/'.$image.'" alt=""></h2>';
                        echo'</div>';
                    }
                    ?>
                    
                    
                    
                </div>
            </div>
            <div class="subscribe">
                <h2>S'abonner</h2>
                <form action="" method="post">
                    <input type="text" name="nom" placeholder="Nom">
                    <input type="text" name="prenom" placeholder="Prenom">
                    <input type="Email" name="email" placeholder="Email">
                    <input type="submit" name="abonner" value="S'abonner">
                    
                </form>
            </div>
        </div>
        
    </div>
    
    <script>
        var owl = $('.owl-carousel');
      owl.owlCarousel({
        margin: 10,
        nav: true,
        loop: true,
        navText:["<ion-icon name='caret-back-outline'></ion-icon>","<ion-icon name='caret-forward-outline'></ion-icon>"],
        responsive: {
          0: {
            items: 1
          },
          600: {
            items: 2
          },
          1000: {
            items: 3
          }
        }
      })
    </script>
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

    <!-- ================================les icones============================== -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="./menu.js"></script>
    <script src="./date.js"></script>
    <script src="./pagination.js"></script>
    
</body>
</html>