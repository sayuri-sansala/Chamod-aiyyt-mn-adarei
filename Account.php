<?php
include_once("connect.php");

if ($_POST["submit"]) {
    $account_image = $_FILES["account_image"] ["name"];
    $offers = $_POST["offers"];

    $ext = pathinfo($account_image,PATHINFO_EXTENSION);
    $allowedTypes = array("jpg","jpeg","png","gif","jfif");
    $tempName = $_FILES["account_image"] ["tmp_name"];
    $targetPath = "uploads/".$account_image;

    if(in_array($ext, $allowedTypes)){
        if(move_uploaded_file($tempName,$targetPath)){
            $query = "INSERT INTO 1account (account_image,offers) VALUES ('$account_image','$offers')";
            if(mysqli_query($conn, $query)){
                echo "";
            }else{
                echo "Something is wrong";
            }
        }else{ 
           echo "File is not uploaded";
        }
    }else{
        echo "Your files are not allowed";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niko Gaming Footer</title>
    <link rel="stylesheet" href="Account_detailed/Account.css">
    <!--header css-->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    
 </head>
  <body>
    <!--Navbar-->
    <header>
        <a href="aboutus.html" class="logo">
            <img src ="currencyDetail/currency style\currency img\new-logo.png">
        </a>


         <!--Menu Icon-->
         <i class='bx bx-menu' id="menu-icon"></i>


        <!--links-->
        <ul class="navbar">
            <li><a href="index.html">HOME</a></li>
            <li><a style="color: red;" href="Account.php">ACCOUNT</a></li>
            <li><a href="currency.html">GAME CURRENCY</a></li>
            <li><a href="accountboosting.html">ACCOUNT BOOSTING</a></li>
            <li><a href="I&S.html">ITEM & SKIN</a></li>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="cust.html">Reviews</a></li>
        </ul>


        <!--icons-->
        <div class="header-icon">
            <i class='bx bx-search-alt-2' id="search-icon"></i>
        </div>
        
        <!--search icon-->
        <div class="search-box">
            <input type="search" placeholder="search here...">
        </div>

    </header>
    <!--Main-->
 

<main>
    <div class="container">
    <?php
include_once("connect.php");

// Fetch data from the database
$query = "SELECT * FROM 1account";
$result = mysqli_query($conn, $query);

        echo "<div class='slide'>";
            
            if ($result-> num_rows>0) {
                while ($row = mysqli_fetch_array($result)) {

                    $offers = $row["offers"]; 
                    $account_image = $row["account_image"];   
                    $imageUrl = "uploads/" .$account_image;               

                    echo "
                    <div class='item' style='background-image: url($imageUrl);'>
                        <div class='des'>$offers<a href='Account_detailed.php'>See More</a></div>
                        <div class='content'></div>
                    </div>";
                }
            }
            ?>
        </div>

        <div class="button">
            <span class="prev"></span>
            <span class="next"></span>
        </div>
    </div>
</main>
    <!-- footer -->
    <footer class="footer">

      <!-- Video Wrapper -->
  <div class="video-wrapper">
      <video autoplay muted loop playsinline>
          <source src="Account_detailed/image/footer img/footer.mp4" type="video/mp4">
          Your browser does not support the video tag.
      </video>
  </div>

      <div class="footer-container">
          <!-- Logo Section -->
          <div class="footer-section">
              <ul>
                  <li><img src="Account_detailed/image/footer img/logo.jfif" alt="Niko Gaming Logo" class="logo"></li>
                  <li class="name"> <p>NIKO GAMING</p></li>
              </ul>    
          </div>

          <!-- About Section -->
          
          <div class="footer-section">
             <h3>ABOUT</h3>
              <pre>

              </pre>
              <ul>
                    <li><a href="privacypolicy.html">Privacy and Policy</a></li>
                    <li><a href="termsconditions.html">Terms & Conditions</a></li>
                    <li><a href="./contact/contact.php">Contact Us</a></li>
              </ul>
          </div>

          <!-- Niko Gaming Section -->
          <div class="footer-section">
              <h3>NIKO GAMING</h3>
              <pre>

              </pre>
              <ul>
                    <li><a style="color: red;" href="Account.php">Accounts</a></li>
                    <li><a href="currency.html">Gaming currency</a></li>
                    <li><a href="accountboosting.html">Account Boosting</a></li>
                    <li><a href="I&S.html">Item & Skills</a></li>
                    <li><a href="aboutus.html">About Us</a></li>
                    <li><a href="cust.html">Reviews</a></li>
              </ul>
          </div>
         
          <!-- Address Section -->
          <div class="footer-section">
              <h3>ADDRESSES</h3>
              <pre>

              </pre>
              <ul>
                  <li>+947 742 9453</li>
                  <li>nikogamingstore@gmail.com</li> 
                  <pre>

                  </pre>
              </ul>
             
                  <h3>FOLLOWUS</h3>
                
                  <div class="social-icons">
                        <a href="https://www.facebook.com/share/1BagDKmFFa/"><img src="img/icons8-facebook-48.png" alt="Facebook"></a>
                        <a href="https://youtube.com/@nikogamingsl6564?si=kfN_H3ZpleF-SKML"><img src="img/icons8-youtube-48.png" alt="youtube"></a>
                        <a href="t.me/NikoGamingStore"><img src="img/icons8-telegram-48 (1).png.crdownload" alt="telegram"></a>
                        <a href="Wa.me/+94771427473"><img src="img/icons8-whatsapp-48.png.crdownload" alt="WhatsApp"></a>
                        <a href="https://www.tiktok.com/@niko.codm?_t=ZS-8tnaLXy7feK&_r=1"><img src="img/icons8-tiktok-48.png.crdownload" alt="TikTok"></a>
                  </div>
          
          </div>

              <!-- Copyright Section -->
          <div class="footerBottom">
              <p>Copyright &copy;2025:Designed by <span class="designer">NIKO GAMING</span></p>
          </div>
    

      </div>
  </footer>
  <!-- script file -->
    <script src="Account_detailed/abc.js"></script>
    <script src="Account_detailed/nav.js"></script>

  </body>
</html>