<?php

require_once("../pageHost/db.php");
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
if (isset($_POST['envoyer'])) {
    # code...
    $to=$_POST['email'];
    $subject="Front Operation de defenseurs des ecosystemes ecologiques";
    $message=$_POST['message'];
    $headers='From:info@fode-rdc.com'."\r\n".'Reply-To:info@fode-rdc.com'."\r\n".'X-Mailer:PHP/'.phpversion();
    mail($to,$subject,$message,$headers);
    echo"<script>alert('Message envoyer avec succes')</script>";
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FODE Messagerie</title>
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
                        <span class="title">FODE-MESSAGE</span>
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
                        <input type="text" id="filtreMois" placeholder="Filtrer par date">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post">
                    
                    <div class="header">
                        Send SMS
                    </div>
                    <div class="element">
                        <label for="username">Email</label>
                        <input type="email" id="username" name="email" required>
                    </div>
                    <div class="element">
                        <label for="text">Message</label>
                        <textarea name="message" id="" cols="30" rows="10" required></textarea>
                    </div>
                    <div class="element">
                        <button type="submit" name="envoyer">Envoyer</button>
                    </div>
                </form>
            </div>
            <!-- ===================== order details list=========================== -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>FODE Messagerie</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> Répondre</a>
                    </div>

                    <table id="tableau">
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Nom</td>
                                <td>Prénom</td>
                                <td>Email</td>
                                <td>Messages</td>
                                <td>date</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM messagerie");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (isset($_POST['delete'])) {
                            $id= $_POST['id'];
                            $query=$pdo->prepare('DELETE FROM messagerie WHERE id=:id');
                            $query->execute(array('id'=>$id));
                            
                        }
                        foreach($articles as $article){
                           
                           echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';               
                            echo '<td>'.$article['nom'].'</td>';
                            echo '<td>'.$article['prenom'].'</td>';
                            echo '<td>'.$article['email'].'</td>';
                            echo '<td>'.$article['message'].'</td>';
                            echo '<td>'.$article['date'].'</td>';
                            echo "<td>";
                            echo "<form action='gallery.php' method='post'>";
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
              let dateCell = row.querySelector('td:nth-child(6)');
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
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>