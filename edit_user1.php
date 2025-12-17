<?php
include 'connect.php';

$id = $_GET['id'];

// Fetch user data
$sql = "SELECT * FROM account WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>NIKO GAMING</h2>
        
        <div class="product-form">
            <h3>ADD A NEW ACCOUNT DETAILED</h3>
            <form action="Account_detailed.php" method="post" enctype="multipart/form-data">
            <div class=b>
            <label> Details Image:</label>
            <input type="file" name="details_image" id="" placehoder="Account Image:" value="<?php echo $user['details_image']; ?>" required>
            </div>

            <div class=b>
            <label>Details:</label>
            <input type="text" name="details" id="" placehoder="Offers Size:" value="<?php echo $user['details']; ?>" required>
            </div>

            <div class=b>
            <label>Price:</label> 
            <input type="textarea" name="price" id="" placehoder="Offers Size:" value="<?php echo $user['price']; ?>" required>
            </div>

            <div class=b>
            <label>Code:</label>
            <input type="text" name="code" id="" placehoder="Offers Size:" value="<?php echo $user['code']; ?>" required>
            </div>

            <input type="submit" value="Upload" class=bc name="submit">
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Details Image</th>
                    <th>Details</th>
                    <th>Price</th>
                    <th>Code</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                <?php
include_once("connect.php");

// Fetch data from the database
$query = "SELECT * FROM account";
$result = mysqli_query($conn, $query);

      echo "<div class='slide'>";
          
          if ($result-> num_rows>0) {
              while ($row = mysqli_fetch_array($result)) {

                  $offers = $row["details"]; 
                  $offers = $row["price"]; 
                  $offers = $row["code"]; 
                  $account_image = $row["details_image"];   
                  $imageUrl = "uploads/" .$account_image;  

                    echo "<tr>
                        <div class='card'>
                            <td><img src='" . htmlspecialchars($row['details_image']) . "' style='width: 100%;'></td>
                            <div class='info'>
                                <td><h3>" . htmlspecialchars($row['details']) . "</h3></td>
                                <td><pre><b class='btn1'>$ " . htmlspecialchars($row['price']) . " USD</b></td>   
                                <td><b  class='btn2'>" . htmlspecialchars($row['code']) . "</b> </pre></td>
                                <td><button class='edit-btn'><a href='edit_user1.php?id=" . $row['id'] . "'>Edit</a></button>
                                    <button class='delete-btn'><a href='delete.php?id=" .$row['id']."'onclick=\"return confirm ('Are you sure you want to delete this user?');\">Delete</a></button></td>
                                    
                            </div>
                        </div>
                    </tr>";

                }
            }
            ?>
            </tr>
            </tbody>
        </table>
    </div>
</body>
</html>