<?php 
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
$id = $_GET["id"];


// Récupération des images associées à l'article
$stmt = $pdo->prepare("SELECT * FROM evenement_image WHERE event_id = ?");
$stmt->execute([$id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Récupération des informations de l'article
$stmt = $pdo->prepare("SELECT * FROM evenement WHERE id = ?");
$stmt->execute([$id]);
$articled = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php
$id=$_GET['id'];
if (isset($_POST['commentaire'])) {
    # code...
   
    $nom=$_POST['nom'];
    $comments=$_POST['comments'];
    $stm=$pdo->prepare("INSERT INTO commentaire (id,nom,comments) VALUES (?,?,?)");
    $stm->execute([$id,$nom,$comments]);
    header("location:evenement.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="./pageHost/images/icon.jpg">
    <link rel="stylesheet" href="./index.css">
    <link rel="stylesheet" href="./blogDetails.css">
    <title>Details</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
    
    <div class="logos2">
        <img src="./pageHost/videos/<?php echo $articled['image']?>" alt="">
    </div>
    <section class="historique">
        
        <div class="content container" >
            <div class="div">
                <h1><?php echo $articled['titre']?></h1>
                <div class="mark">
                    <div class="content">
                        <i class='bx bxs-calendar-alt'></i> 
                        <p><?php echo $articled['date']?></p>
                    </div>
                    <div class="content">
                        <i class='bx bxs-bell'></i>                        
                        <p>Posté par le service d'édition Fode-RDC</p>
                    </div>
                </div>
            </div>
            <div class="contenu">
                
                <p>
                <?php echo $articled['paragraphe1']?>
                </p>
            </div>
            <div class="contenu">
                <p>
                <?php echo $articled['paragraphe2']?>
                </p>
            </div>
            <div class="contenu">
                <p>
                <?php echo $articled['paragraphe3']?>
                </p>
            </div>
            <div class="contenu">
                <p>
                <?php echo $articled['paragraphe4']?>
                </p>
                <p>
                <?php echo $articled['paragraphe5']?>
                </p>
            </div>
            
        </div>
    </section>
    <div class="imagesGestion container">
        <h2>Images supplémentaires</h2>
        <div class="owl-carousel owl-theme">
            <?php 
            foreach ($images as $image) {
                # code...
                echo'<div class="item">';
                echo'<h2><img src="./pageHost/videos/'.$image['filename'].'" alt=""></h2>';
                echo'</div>';
            }
            ?>
            
            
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
    <section>
        <div class="commnts container">
            <h2>Commentaires</h2>
            <div class="pack" id="affichage">
            <?php
                    //recuperation des commentaires
                    $id2=$_GET['id'];
                    $stm=$pdo->prepare("SELECT * FROM commentaire WHERE id=?");
                    $stm->execute([$id2]);
                    $articles = $stm->fetchALL(PDO::FETCH_ASSOC);
                    foreach ($articles as $article) {
                        echo'<div class="posts">';
                        echo'<i class="bx bxs-user-circle"></i>';
                        echo'<div class="content">';
                        echo'<p>'.$article["nom"].'</p>';
                        echo'<p>'.$article["comments"].'</p>';
                        echo'</div>';
                        echo'</div>';
                    };
                ?>
                
            </div>
            <form action="" method="post">
                <input type="text" name="nom" placeholder="Nom complet...">
                <textarea name="comments" id="" cols="30" rows="10" placeholder="Commenter..."></textarea>
                <button type="submit" name="commentaire" >
                    <i class='bx bxs-paper-plane'></i>
                </button>
            </form>
        </div>
    </section>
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
</body>
</html>