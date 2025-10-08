<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "honours_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['firstname'])) {

  $firstname = $_POST['firstname'];
  $lastname = $_POST['lastname'];
  $mobilenumber = $_POST['mobilenumber'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $sql = "INSERT INTO students (firstname, lastname, mobilenumber, email, password)
          VALUES ('$firstname', '$lastname', '$mobilenumber', '$email', '$pass')";

  if ($conn->query($sql) === TRUE) {
      echo "Registered successfully for Honours!";
  } else {
      echo "Error: " . $conn->error;
  }

} else {
  echo "Please submit the form from the registration page.";
}

$conn->close();
?>
