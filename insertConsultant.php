<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Insert Consultant</title>
</head>
<body>
<h2>ADD A NEW CONSULTANT</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name   = $_POST["ConsName"];
    $level  = $_POST["ConsLevel"];
    $dob    = $_POST["ConsDOB"];
    $missId = $_POST["missId"];

    // Connect to database
    $conn = new mysqli("localhost", "root", "", "sbs1");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert query
    $sql = "INSERT INTO consultant (ConsName, ConsLevel, ConsDOB, missId) 
            VALUES ('$name', '$level', '$dob', '$missId')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>Data successfully added to the database!</p>";
        echo "<script>
                setTimeout(function(){
                    window.location.href = 'search.php';
                }, 3000);
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else {
?>
    <!-- Form for adding a consultant -->
    <form method="post" action="">
        <label for="ConsName">Consultant Name:</label><br>
        <input type="text" name="ConsName" id="ConsName" required><br><br>

        <label for="ConsLevel">Consultant Level:</label><br>
        <input type="text" name="ConsLevel" id="ConsLevel" required><br><br>

        <label for="ConsDOB">Date of Birth:</label><br>
        <input type="date" name="ConsDOB" id="ConsDOB" required><br><br>

        <label for="missId">Mission ID:</label><br>
        <input type="text" name="missId" id="missId" required><br><br>

        <button type="submit">Add Consultant</button>
    </form>
<?php
}
?>
</body>
</html>
