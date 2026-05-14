<?php 
require_once("../pageHost/db.php");
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
if (isset($_POST['modif'])) {
    # code...
    $option=$_POST['option'];
    $valeur=$_POST['valeur'];
    if($option=='Facebook'){
        $req=$pdo->prepare('UPDATE liens SET valeurs=:valeur WHERE id=1');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }elseif($option=='Whatsapp'){
        $req=$pdo->prepare('UPDATE liens SET valeurs=:valeur WHERE id=2');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }elseif($option=='Email'){
        $req=$pdo->prepare('UPDATE liens SET valeurs=:valeur WHERE id=3');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }elseif($option=='Numero'){
        $req=$pdo->prepare('UPDATE liens SET valeurs=:valeur WHERE id=4');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FODE liens</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/edition.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js" integrity="sha512-gY25nC63ddE0LcLPhxUJGFxa2GoIyA5FLym4UJqHDEMHjp8RET6Zn/SHo1sltt3WuVtqfyxECP38/daUc/WVEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <!--================= Navigation =======================-->
    <div class="container">
    <div class="navigation">
            <ul>
                <li>
                    <a href="#">
                        <ion-icon name="globe-outline"></ion-icon>
                        <span class="title">FODE-LIENS</span>
                    </a>
                </li>
                <li>
                    <a href="./index.php">
                        <ion-icon name="logo-windows"></ion-icon>
                        <span class="title">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="./edition.php">
                        <ion-icon name="create-outline"></ion-icon>
                        <span class="title">Edition</span>
                    </a>
                </li>
                <li>
                    <a href="./message.php">
                        <ion-icon name="chatbox-ellipses-outline"></ion-icon>
                        <span class="title">Messages</span>
                    </a>
                </li>
                <li>
                    <a href="./social.php">
                        <ion-icon name="share-social-outline"></ion-icon>
                        <span class="title">Liens sociaux</span>
                    </a>
                </li>
                <li>
                    <a href="./abonnes.php">
                        <ion-icon name="notifications-outline"></ion-icon>
                        <span class="title">Abonnés</span>
                    </a>
                </li>
                <li>
                    <a href="./membres.php">
                        <ion-icon name="people-outline"></ion-icon>
                        <span class="title">Membres inscrits</span>
                    </a>
                </li>
                <li>
                    <a href="./gallery.php">
                        <ion-icon name="albums-outline"></ion-icon>
                        <span class="title">Fode Gallery</span>
                    </a>
                    
                </li>
                <li>
                    <a href="./videos.php">
                        <ion-icon name="videocam-outline"></ion-icon>
                        <span class="title">Fode Videos</span>
                    </a>
                </li>
                <li>
                    <a href="./deconnexion.php">
                        <ion-icon name="exit-outline"></ion-icon>
                        <span class="title">Se déconnecter</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- ========================main========================== -->
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

               <div class="search">
                    <label for="">
                        <input type="text" placeholder="Filtrer">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post">
                    
                    <div class="header">
                        FODE
                    </div>
                    <div class="element">
                        <select name="option" id="">
                            <option value="Facebook" selected>Facebook</option>
                            <option value="Whatsapp">Whatsapp</option>
                            <option value="Numero">Numero</option>
                            <option value="Email">Email</option>
                        </select>
                    </div>
                    <div class="element">
                        <input type="text" name="valeur" placeholder="Copier ici">
                    </div>
                    <div class="element">
                        <button type="submit" name="modif">Modifier</button>
                    </div>
                </form>
            </div>
            <!-- ===================== order details list=========================== -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>FODE Social</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> Mise à jour</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Nom</td>
                                <td>Valeurs</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM liens");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach($articles as $article){
                            
                            echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo '<td>'.$article['nom'].'</td>';
                            echo '<td>'.$article['valeurs'].'</td>';
                            
                            echo'</tr>';
                        }
                        ?> 
                        </tbody>
                    </table>
                </div>
                
            </div>
            
        </div>
    </div>
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/opeClose.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>