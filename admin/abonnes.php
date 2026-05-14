<?php 
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}

require_once("../pageHost/db.php");
if (isset($_POST['envoyer'])) {
    # code...
    $sql=$pdo->prepare("SELECT email FROM abonne");
    $sql->execute();
    if ($sql->rowCount()>0) {
        # code...
        while ($row=$sql->fetch(PDO::FETCH_ASSOC)) {
            # code...
            $email=$row['email'];
            $subject="Message importante";
            $message=$_POST['message'];
            $headers='From:info@fode-rdc.com'."\r\n".'Reply-To:info@fode-rdc.com'."\r\n".'X-Mailer:PHP/'.phpversion();
            mail($email,$subject,$message,$headers);
        }
        echo"<script>alert('Email envoyer avec succes')</script>";
        header('location:abonnes.php');
        
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FODE Abonnés</title>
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
                        <span class="title">FODE-ABONNES</span>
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
                        <input type="text" id="filtreMois" placeholder="Filtrer par email">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post">
                    
                    <div class="header">
                        Envoyer un SMS à vos abonnés
                    </div>
                    
                    <div class="element">
                        <label for="text">Message</label>
                        <textarea name="message" id="" cols="30" rows="10"></textarea>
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
                        <h2>Abonnés FODE</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> Envoyer un mail</a>
                    </div>

                    <table id="tableau">
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Nom</td>
                                <td>Mails</td>
                                <td>date</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM abonne");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach($articles as $article){
                           
                            echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo '<td>'.$article['nom'].'</td>';
                           
                            echo   '<td>'.$article['email'].'</td>';
                            echo '<td>'.$article['date'].'</td>';
                            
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
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>