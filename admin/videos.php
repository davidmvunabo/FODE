 <?php
 require_once ("../pageHost/db.php");
 session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
 if (isset($_POST['ajouter'])) {
    # code...
    //verification des champs
    $file=$_FILES['video'];
    $fileName=$file['name'];
    $fileTmpName=$file['tmp_name'];
    $fileSize = $file["size"];
    $fileError=$file['error'];
    //verification du format
    $fileExt=strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
    if ($fileExt=='mp4'|| $fileExt=='mp3') {
        if ($fileError===0) {
            if ($fileSize<100000000) {
                //nom unique pour le fichier
                $fileDestination=uniqid('',true).'_'.$fileName;
                //deplacement du fichier vers la destination
                move_uploaded_file($fileTmpName,'../pageHost/videos/'.$fileDestination);
                $titre=$_POST['titre'];
                $date=date("y-m-d");
                $sql=$pdo->prepare("INSERT INTO videos (video,titre,date) VALUES (?,?,?)");
                $sql->execute([$fileDestination,$titre,$date]);
                header("location:videos.php");
            } else{
                echo'<script> alert("Verifier la taille de la video")</script>';
            }
        }
    } else{
        echo'<script> alert("Verifier le format de la video")</script>';
    } 
}


 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FODE VIDEO</title>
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
                        <span class="title">FODE-VIDEOS</span>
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
                        <input type="text" id="filtreMois" placeholder="Filtrer par Titre">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post" enctype="multipart/form-data" id="form">
                    
                    <div class="header">
                        VIDEO
                    </div>
                    <div class="element">
                        <input type="text" name="titre" placeholder="Titre" id="titre" required>
                        <label for="images" id="Imagelabel" class="label"><ion-icon name="videocam-outline"></ion-icon> Entrez une video</label>
                        <input type="file" id="images" name="video">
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
                        <h2>FODE VIDEO</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> + Ajouter une video</a>
                    </div>

                    <table id="tableau">
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Videos</td>
                                <td>Titre</td>
                                <td>date</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (isset($_POST['delete'])) {
                            $id= $_POST['id'];
                            $query=$pdo->prepare('DELETE FROM videos WHERE id=:id');
                            $query->execute(array('id'=>$id));
                            
                        }
                        $stmt = $pdo->prepare("SELECT * FROM videos");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach($articles as $article){
                            $videoSrc =  $article["video"];
                            echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo  '<td><video src="../pageHost/videos/' . $videoSrc . '"></video></td>';
                            echo   '<td>'.$article['titre'].'</td>';
                            echo   '<td>'.$article['date'].'</td>';
                            echo "<td>";
                            echo "<form action='videos.php' method='post'>";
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
    <script src="./assets/js/opeClose.js"></script>
    <script src="./assets/js/images4.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>