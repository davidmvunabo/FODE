<?php 
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
require_once("../pageHost/db.php");
if (isset($_POST['ajouter'])) {
    $choixx=$_POST['option'];
    if ($choixx=="Evenement") {
        // Connexion à la base de données
        $file=$_FILES['image'];
        $fileName=$file['name'];
        $fileTmpName=$file['tmp_name'];
        $fileSize = $file["size"];
        $fileError=$file['error'];
        //verification du format
        $fileExt=strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
        if ($fileExt=='jpg'|| $fileExt=='png') {
            if ($fileError===0) {
                if (true) {
                    //nom unique pour le fichier
                    $fileDestination=uniqid('',true).'_'.$fileName;
                    //deplacement du fichier vers la destination
                    move_uploaded_file($fileTmpName,'../pageHost/videos/'.$fileDestination);
                    // Récupération des données du formulaire
                    $titre = $_POST["titre"];
                    $date = date('y-m-d');
                    $paragraphe1 = $_POST["paragraphe1"];
                    $paragraphe2 = $_POST["paragraphe2"];
                    $paragraphe3 = $_POST["paragraphe3"];
                    $paragraphe4 = $_POST["paragraphe4"];
                    $paragraphe5 = $_POST["paragraphe5"];
                    
                    
            
                    // Insertion dans la base de données
                    $stmt = $pdo->prepare("INSERT INTO evenement (titre,image,paragraphe1,paragraphe2,paragraphe3,paragraphe4,paragraphe5,date) VALUES (?,?,?,?,?,?,?,?)");
                    $stmt->execute([$titre,$fileDestination,$paragraphe1,$paragraphe2,$paragraphe3,$paragraphe4,$paragraphe5,$date]);
                    $articleId = $pdo->lastInsertId(); // Récupération de l'ID de l'article inséré
            
                    // Enregistrement des fichiers uploadés
                    foreach ($_FILES["images"]["tmp_name"] as $key => $tmpName) {
                        $filename = $_FILES["images"]["name"][$key];
                        $filesize = $_FILES["images"]["size"][$key];
                        $filetype = $_FILES["images"]["type"][$key];
                        $fileerror = $_FILES["images"]["error"][$key];
                
                        if ($fileerror == UPLOAD_ERR_OK) {
                            // Déplacement du fichier vers un dossier de stockage
                            $destination =$filename;
                            move_uploaded_file($tmpName,'../pageHost/videos/'.$destination);
                
                            // Insertion dans la base de données
                            $stmt = $pdo->prepare("INSERT INTO evenement_image (event_id, filename, filesize, filetype) VALUES (?, ?, ?, ?)");
                            $stmt->execute([$articleId, $filename, $filesize, $filetype]);
                        }
                    }
              
                }
            }
            header("location:./index.php");
        }else{
            echo'<script>alert("Seul les format png ou jpg sont autorisés")</script>';
        }
        echo "./index.php";
    }
    if ($choixx=="Charbonnier") {
        // Connexion à la base de données
        $file=$_FILES['image'];
        $fileName=$file['name'];
        $fileTmpName=$file['tmp_name'];
        $fileSize = $file["size"];
        $fileError=$file['error'];
        //verification du format
        $fileExt=strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
        if ($fileExt=='jpg'|| $fileExt=='png') {
            if ($fileError===0) {
                if ($fileSize<100000000) {
                    //nom unique pour le fichier
                    $fileDestination=uniqid('',true).'_'.$fileName;
                    //deplacement du fichier vers la destination
                    move_uploaded_file($fileTmpName,'../pageHost/videos/'.$fileDestination);
                    // Récupération des données du formulaire
                    $titre = $_POST["titre"];
                    $date = date('y-m-d');
                    $paragraphe1 = $_POST["paragraphe1"];
                    $paragraphe2 = $_POST["paragraphe2"];
                    $paragraphe3 = $_POST["paragraphe3"];
                    $paragraphe4 = $_POST["paragraphe4"];
                    $paragraphe5 = $_POST["paragraphe5"];
                    
                    
            
                    // Insertion dans la base de données
                    $stmt = $pdo->prepare("INSERT INTO charbonnier (titre,image,paragraphe1,paragraphe2,paragraphe3,paragraphe4,paragraphe5,date) VALUES (?,?,?,?,?,?,?,?)");
                    $stmt->execute([$titre,$fileDestination,$paragraphe1,$paragraphe2,$paragraphe3,$paragraphe4,$paragraphe5,$date]);
                    $articleId = $pdo->lastInsertId(); // Récupération de l'ID de l'article inséré
            
                    // Enregistrement des fichiers uploadés
                    foreach ($_FILES["images"]["tmp_name"] as $key => $tmpName) {
                        $filename = $_FILES["images"]["name"][$key];
                        $filesize = $_FILES["images"]["size"][$key];
                        $filetype = $_FILES["images"]["type"][$key];
                        $fileerror = $_FILES["images"]["error"][$key];
                
                        if ($fileerror == UPLOAD_ERR_OK) {
                            // Déplacement du fichier vers un dossier de stockage
                            $destination =$filename;
                            move_uploaded_file($tmpName,'../pageHost/videos/'.$destination);
                
                            // Insertion dans la base de données
                            $stmt = $pdo->prepare("INSERT INTO charbonnier_image (char_id, filename, filesize, filetype) VALUES (?, ?, ?, ?)");
                            $stmt->execute([$articleId, $filename, $filesize, $filetype]);
                        }
                    }
                 
                }
            }
            header("./index.php");
        }else{
            echo'<script>alert("Seul les format png ou jpg sont autorisés")</script>';
        }
    }
    if ($choixx=="Planteur") {
        // Connexion à la base de données
        $file=$_FILES['image'];
        $fileName=$file['name'];
        $fileTmpName=$file['tmp_name'];
        $fileSize = $file["size"];
        $fileError=$file['error'];
        //verification du format
        $fileExt=strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
        if ($fileExt=='jpg'|| $fileExt=='png') {
            if ($fileError===0) {
                if ($fileSize<100000000) {
                    //nom unique pour le fichier
                    $fileDestination=uniqid('',true).'_'.$fileName;
                    //deplacement du fichier vers la destination
                    move_uploaded_file($fileTmpName,'../pageHost/videos/'.$fileDestination);
                    // Récupération des données du formulaire
                    $titre = $_POST["titre"];
                    $date = date('y-m-d');
                    $paragraphe1 = $_POST["paragraphe1"];
                    $paragraphe2 = $_POST["paragraphe2"];
                    $paragraphe3 = $_POST["paragraphe3"];
                    $paragraphe4 = $_POST["paragraphe4"];
                    $paragraphe5 = $_POST["paragraphe5"];
                    
                    
            
                    // Insertion dans la base de données
                    $stmt = $pdo->prepare("INSERT INTO planteurs (titre,image,paragraphe1,paragraphe2,paragraphe3,paragraphe4,paragraphe5,date) VALUES (?,?,?,?,?,?,?,?)");
                    $stmt->execute([$titre,$fileDestination,$paragraphe1,$paragraphe2,$paragraphe3,$paragraphe4,$paragraphe5,$date]);
                    $articleId = $pdo->lastInsertId(); // Récupération de l'ID de l'article inséré
            
                    // Enregistrement des fichiers uploadés
                    foreach ($_FILES["images"]["tmp_name"] as $key => $tmpName) {
                        $filename = $_FILES["images"]["name"][$key];
                        $filesize = $_FILES["images"]["size"][$key];
                        $filetype = $_FILES["images"]["type"][$key];
                        $fileerror = $_FILES["images"]["error"][$key];
                
                        if ($fileerror == UPLOAD_ERR_OK) {
                            // Déplacement du fichier vers un dossier de stockage
                            $destination =$filename;
                            move_uploaded_file($tmpName,'../pageHost/videos/'.$destination);
                
                            // Insertion dans la base de données
                            $stmt = $pdo->prepare("INSERT INTO planteurs_image (plant_id, filename, filesize, filetype) VALUES (?, ?, ?, ?)");
                            $stmt->execute([$articleId, $filename, $filesize, $filetype]);
                            
                        }
                    }
                    
                }
            }
            header("./index.php");
        }else{
            echo'<script>alert("Seul les format png ou jpg sont autorisés")</script>';
        }
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FODE Edition</title>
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
                        <span class="title">FODE-EDIT</span>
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
                        <input type="text" id="filtreMois" placeholder="Filtrer par titre">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post" enctype="multipart/form-data">
                    
                    <div class="element">
                        <input type="text"  placeholder="Titre" name="titre">
                    </div>
                    <div class="element">
                        <label for="images" id="img" class="label"> <ion-icon name="image-outline"></ion-icon><p id="Imagelabel">Choisir une image</p></label>
                        <input type="file" id="images" name="image" >
                    </div>
                    <div class="element">
                        <label for="images2" id="img" class="label"> <ion-icon name="images-outline"></ion-icon><p id="Imagelabel2">Images suplémentaires</p></label>
                        <input type="file" id="images2" name="images[]" multiple>
                    </div>
                    <div class="element">
                        <select name="option" id="">
                            <option value="Evenement" selected>Evenement</option>
                            <option value="Charbonnier">Charbonnier</option>
                            <option value="Planteur">Planteur</option>
                        </select>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe1" id="" cols="30" rows="10" placeholder="paragraphe1"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe2" id="" cols="30" rows="10" placeholder="paragraphe2"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe3" id="" cols="30" rows="10" placeholder="paragraphe3"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe4" id="" cols="30" rows="10" placeholder="paragraphe4"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe5" id="" cols="30" rows="10" placeholder="paragraphe5"></textarea>
                    </div>
                    <div class="element">
                        <button type="submit" name="ajouter">Ajouter</button>
                    </div>
                    
                </form>
            </div>
            <!-- ===================== order details list=========================== -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>Les articles postés</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> + Ajouter</a>
                    </div>

                    <table id="tableau">
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Statut</td>
                                <td>Titre</td>
                                <td>date</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM evenement");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (isset($_POST['delete'])) {
                            $id= $_POST['id'];
                            $query=$pdo->prepare('DELETE FROM evenement WHERE id=:id');
                            $query->execute(array('id'=>$id));
                        
                        }
                        foreach($articles as $article){
                            
                           echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo  '<td>Evenement</td>';
                            echo  '<td>'.$article['titre'].'</td>';
                           
                            echo   '<td>'.$article['date'].'</td>';
                            echo "<td>";
                            echo "<form action='edition.php' method='post'>";
                            echo "<input type='hidden' name='id' value='".$article['id']."'>";
                            echo "<button type='submit' name='delete'><ion-icon name='trash-outline'></button>";
                            echo "</form>";
                            echo "</td>";
                            echo'</tr>';
                        }
                        ?> 
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM planteurs");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (isset($_POST['delete'])) {
                            $id= $_POST['id'];
                            $query=$pdo->prepare('DELETE FROM planteurs WHERE id=:id');
                            $query->execute(array('id'=>$id));
                  
                        }
                        foreach($articles as $article){
                            
                           echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo  '<td>Planteurs</td>';
                            echo  '<td>'.$article['titre'].'</td>';
                           
                            echo   '<td>'.$article['date'].'</td>';
                            echo "<td>";
                            echo "<form action='edition.php' method='post'>";
                            echo "<input type='hidden' name='id' value='".$article['id']."'>";
                            echo "<button type='submit' name='delete'><ion-icon name='trash-outline'></button>";
                            echo "</form>";
                            echo "</td>";
                            echo'</tr>';
                        }
                        ?>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM charbonnier");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (isset($_POST['delete'])) {
                            $id= $_POST['id'];
                            $query=$pdo->prepare('DELETE FROM charbonnier WHERE id=:id');
                            $query->execute(array('id'=>$id));
                          
                        }
                        foreach($articles as $article){
                            
                           echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo  '<td>Charbonnier</td>';
                            echo  '<td>'.$article['titre'].'</td>';
                           
                            echo   '<td>'.$article['date'].'</td>';
                            echo "<td>";
                            echo "<form action='edition.php' method='post'>";
                            echo "<input type='hidden' name='id' value='".$article['id']."'>";
                            echo "<button type='submit' name='delete'><ion-icon name='trash-outline'></button>";
                            echo "</form>";
                            echo "</td>";
                            echo'</tr>';
                        }
                        ?>
                            
                        </tbody>
                    </table>
                </div>
                
            </div>
            
        </div>
    </div>
    <script>
        document.getElementById('filtreMois').addEventListener('keyup', function() {
            let inputValue = this.value.toLowerCase();
            let rows = document.querySelectorAll('#tableau tbody tr');
            
            rows.forEach(function(row) {
              let dateCell = row.querySelector('td:nth-child(3)');
              let dateValue = dateCell.textContent || dateCell.innerText;
              
              if (dateValue.toLowerCase().indexOf(inputValue) > -1) {
                row.style.display = '';
              } else {
                row.style.display = 'none';
              }
            });
          });
    </script>
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/images.js"></script>
    <script src="./assets/js/images2.js"></script>
    <script src="./assets/js/opeClose.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>