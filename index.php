<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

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
                      <div class='des'>$offers<a href='Account_detailed/Account_detailed_1.html'>See More</a></div>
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

</body>
</html>
