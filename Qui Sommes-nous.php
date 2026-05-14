<?php
require_once("./pageHost/db.php");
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
            <P><a href="">F.O.D.E</a></P>
        </div>
    </div>
    <section class="historique">
        
        <div class="content container" >
            <div class="contenu">
                <p>
                    <span><a href="#">F</a>ODE</span> est né d’un constant amère de la dégradation des écosystèmes environnementaux due à la destruction avide et à grande échelle de nos écosystèmes écologiques par l’homme depuis 1993 dans le milieu environnemental de Virunga.
                </p>
            </div>
            <div class="contenu">
                <p>
                    Constatant que cette ruine [déforestation démesurée, pollution non contrôlée de l’atmosphère et dégradation des lacs et des rivières] pourra entrainer une destruction totale de l’environnement et par conséquence des vies humaines, Nous avons pensé de créer un front qui pourra tant soit peu juguler ces dommages déjà causés aux écosystèmes ; ainsi nous sommes bien rassurés qu’en unissant nos efforts pour le bien de l’humanité ; avec un programme cohérant de la restauration de ces écosystèmes ; il est possible de faire marche arrière même si des sérieux dégâts ont été infligés à l’environnement et au paysage des Virunga.
                </p>
            </div>
            <div class="contenu">
                <p>
                    Le rayon d’action de FODE ; situé dans le grand paysage des Virunga où nous trouvons le parc national de Virunga qui est une aire protégée aux multiples écosystèmes riche en biodiversité et entouré par une surpopulation des habitants paupérisés par des guerres endémiques depuis 1993. Cette population se rabat sur les ressources naturelles du parc au point où l’UNESCO l’a déclaré « <span>patrimoine mondial en péril</span> ». Nous y retrouvons des espèces endémiques de la faune et de la flore tel que ; les gorilles de montagne dans le secteur Mikeno, les Eléphants, les Buffles, Hippopotames…dans le secteur centre et toute une variété d’oiseaux dans le secteur de lulimbi, Un paysage fascinant des rivières et des lacs entouré d’arbres et forêts naturelles ; des roches volcaniques et géologiques qui embellissent des plaines et montagnes luxurieuses .
                </p>
            </div>
            <div class="contenu">
                <p>
                    Autour du Pnvi, existent des grandes agglomérations ; où les populations pratiquent l’agriculture et l’élevage comme activités soutenant leur subsistance avec des méthodes traditionnelles et rudimentaires sur un sol trop épuisé.
                </p>
                <p>
                    Depuis 1993 ; a causes des guerres endémiques qui s’observent dans le milieu ; l’insécurité est omniprésente dans et autour du parc ; ce qui crée la misère au sein de la population qui s’abat aux ressources naturelles du parc national des Virunga. Cette richesse jadis bio diversifiée dans un écosystème cohérant qui était le havre de tous les êtres vivants (hommes, arbres, animaux et eaux douces) est en train de devenir un cauchemar à l’existence de tout être vivant dans ce milieu.
                </p>
            </div>
            <div class="contenu">
                <p>
                    Emu du désir de protéger et de la nécessité de survivre ; un groupe des volontaires environnementalistes s’est donné rendez-vous pour étudier cette énigme « conserver et survivre » car les deux concepts sont indissociables. Car comme le dit dans le rapport de BRUNDTLAND 1987 dans notre avenir à tous « Le développement qui rencontre les besoins du présent sans compromettre ceux des générations futures » afin que dans le moyen et le long terme ; on ne peut dès lors dissocier population ; environnement et développement. Dans l’hypothèse de vouloir protéger et développer ce groupe s’est fixé les objectifs suivants depuis 2005 :
                </p>
            </div>
        </div>
    </section>
    <section class=" histori mission container">
        <div class="all container">
            <div class="text">
                <h1>FODE-OBJECTIFS</h1>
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
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Faire un lobbying auprès des organisations nationales et internationales ainsi que les communautés internationales de nous soutenir à faire face et résoudre les problèmes que soulèvent la protection et l’amélioration de l’environnement, surtout dans notre paysage des Virunga.            
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class=" histori mission container">
        <div class="all container">
            <div class="text">
                <h1>FODE-REALISATION</h1>
            </div>
            <div class="content">
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Nous avons réussi à reboiser plus de 1500 hectares autour du parc national de Virunga en collaboration avec les communautés locales, en partenariat avec WWF et Mercy Corps
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Nous avons facilité des médiations entre les communautés locales et l'Institut pour la Conservation de la Nature concernant la spoliation des aires protégées et des conflits liés à la divagation des animaux du parc. 
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Nous avons mené des actions d'éducation environnementale en utilisant des radios locales, ainsi que des débâts et des campagnes de Sensibilisation dans les écoles et les lieux publics.
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        Nous avons développé des cuisinières économiques qui nécessitent moins de braises et nous avons formé des charbonniers dans la production du charbon de qualité.
                    </div>
                </div>
                <div class="cont">
                    <ion-icon name="logo-buffer" ></ion-icon>
                    <div class="contenu">
                        La fabrication des briquettes à travers les déchets et les résidus des braises; la lutte anti érosive à travers l'agroforesterie, l'aménagement des terres.
                    </div>
                </div>

            </div>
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