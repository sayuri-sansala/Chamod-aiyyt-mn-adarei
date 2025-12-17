<?php
include_once("connect.php");

// Ensure the uploads directory exists
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Handle form submission (Image + Text)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['details_image']) && isset($_POST['details']) && isset($_POST['price']) && isset($_POST['code'])) {
    $target_file = $target_dir . basename($_FILES["details_image"]["name"]);
    $details = $_POST['details'];
    $price = $_POST['price'];
    $code = $_POST['code'];

    if (move_uploaded_file($_FILES["details_image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO account (details_image, details, price, code) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $target_file, $details, $price, $code);
        $stmt->execute();
        echo "<p>Image and text uploaded successfully!</p>";
    } else {
        echo "<p>Error uploading image.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niko Gaming - Accounts</title>
    <link rel="stylesheet" href="Account_detailed.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
</head>
<body>

<header>
        <a href="aboutus.html" class="logo">
            <img src ="currencyDetail/currency style\currency img\new-logo.png">
    </a>
    <i class='bx bx-menu' id="menu-icon"></i>
    <ul class="navbar">
            <li><a href="index.html">HOME</a></li>
            <li><a style="color: red;" href="Account.php">ACCOUNT</a></li>
            <li><a href="currency.html">GAME CURRENCY</a></li>
            <li><a href="accountboosting.html">ACCOUNT BOOSTING</a></li>
            <li><a href="I&S.html">ITEM & SKIN</a></li>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="finals\customer review\cust.html">Reviews</a></li>
    </ul>
    <div class="header-icon">
        <i class='bx bx-search-alt-2' id="search-icon"></i>
    </div>
    <div class="search-box">
        <input type="search" placeholder="Search here...">
    </div>
</header>

<main>
    <div class="wrapper">
        <table>
            <tr>
                <th colspan="2"><h1></h1></th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM account");
            if ($result->num_rows > 0) {
                $counter = 0;
                while ($row = $result->fetch_assoc()) {
                    if ($counter % 2 == 0) echo "<tr>"; 

                    echo "<td>
                        <div class='card'>
                            <img src='" . htmlspecialchars($row['details_image']) . "' style='width: 100%;'>
                            <div class='info'>
                                
                                <h3>" . htmlspecialchars($row['details']) . "</h3>
                                <pre> <a href='' class='btn1'>$ " . htmlspecialchars($row['price']) . " USD</a>                               <a href='' class='btn2'>" . htmlspecialchars($row['code']) . "</a> </pre>
                            </div>
                        </div>
                    </td>";

                    $counter++;
                    if ($counter % 2 == 0) echo "</tr>"; 
                }

                if ($counter % 2 != 0) echo "<td></td></tr>";
            } else {
                echo "<tr><td colspan='2'><p>No accounts available.</p></td></tr>";
            }
            ?>
        </table>
    </div>
</main>

<footer class="footer">
    <div class="video-wrapper">
        <video autoplay muted loop playsinline>
            <source src="image/footer img/footer.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    <div class="footer-container">
        <div class="footer-section">
            <ul>
                <li><img src="image/footer img/logo.jfif" alt="Niko Gaming Logo" class="logo"></li>
                <li class="name"><p>NIKO GAMING</p></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>ABOUT</h3>
            <ul>
                <li><a href="privacypolicy.html">Privacy and Policy</a></li>
                <li><a href="termsconditions.html">Terms & Conditions</a></li>
                <li><a href="./contact/contact.php">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>NIKO GAMING</h3>
            <ul>
                <li><a style="color: red;" href="Account.php">Accounts</a></li>
                <li><a href="currency.html">Gaming currency</a></li>
                <li><a href="accountboosting.html">Account Boosting</a></li>
                <li><a href="I&S.html">Item & Skills</a></li>
                <li><a href="aboutus.html">About Us</a></li>
                <li><a href="finals\customer review\cust.html">Reviews</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>ADDRESSES</h3>
            <ul>
                <li>+947 742 9453</li>
                <li>nikogamingstore@gmail.com</li> 
            </ul>
            <h3>FOLLOW US</h3>
            <div class="social-icons">
                    <a href="https://www.facebook.com/share/1BagDKmFFa/"><img src="img/icons8-facebook-48.png" alt="Facebook"></a>
                    <a href="https://youtube.com/@nikogamingsl6564?si=kfN_H3ZpleF-SKML"><img src="img/icons8-youtube-48.png" alt="youtube"></a>
                    <a href="t.me/NikoGamingStore"><img src="img/icons8-telegram-48 (1).png.crdownload" alt="telegram"></a>
                    <a href="Wa.me/+94771427473"><img src="img/icons8-whatsapp-48.png.crdownload" alt="WhatsApp"></a>
                    <a href="https://www.tiktok.com/@niko.codm?_t=ZS-8tnaLXy7feK&_r=1"><img src="img/icons8-tiktok-48.png.crdownload" alt="TikTok"></a>
            </div>
        </div>
    </div>
    <div class="footerBottom">
        <p>Copyright &copy;2025: Designed by <span class="designer">NIKO GAMING</span></p>
    </div>
</footer>

<script src="nav.js"></script>

</body>
</html>
