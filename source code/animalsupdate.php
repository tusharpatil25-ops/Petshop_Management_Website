<?php  
session_start();
if (!isset($_SESSION['user'])) {
    echo "<script>location.href='login.php'</script>";
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Animal</title>
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', Arial, sans-serif;
            background-color: #2b2b3d;
            color: #fff;
        }

        .topnav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, #11998e, #38ef7d);
            padding: 15px 30px;
            color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .topnav .logo {
            display: flex;
            align-items: center;
        }

        .topnav .logo img {
            height: 50px;
            margin-right: 15px;
        }

        .topnav .logout-btn {
            background-color: #e74c3c;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s ease;
        }

        .topnav .logout-btn:hover {
            background-color: #c0392b;
        }

        .form-container {
            margin: 80px auto;
            width: 90%;
            max-width: 800px;
            background: #333;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .form-container h1 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #38ef7d;
            text-transform: uppercase;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, button {
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #11998e;
            border-radius: 5px;
            font-size: 16px;
            background-color: #444;
            color: #fff;
        }

        input[type="submit"] {
            background-color: #11998e;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #38ef7d;
        }

        input::placeholder {
            color: #bbb;
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <div class="topnav">
        <div class="logo">
            <!-- Logo Reference -->
            <a href="home.php">
                <img src="ic_add_pet.png" alt="Logo">
            </a>
        </div>
        <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>

    <!-- Form Container -->
    <div class="form-container">
        <!-- Heading -->
        <h1>Update Animal</h1>

        <form method="post" action="animalsupdate.php">
            <fieldset>
                <input type="text" name="id" placeholder="Enter Pet ID" required>
                <input type="text" name="category" placeholder="Enter Pet Category" required>
                <input type="text" name="breed" placeholder="Enter Breed" required>
                <input type="number" step="any" name="weight" placeholder="Enter Weight (kg)" min="1" required>
                <input type="number" step="any" name="height" placeholder="Enter Height (cm)" min="15" required>
                <input type="number" name="age" placeholder="Enter Age (months)" min="1" required>
                <input type="text" name="fur" placeholder="Enter Fur" required>
                <input type="number" name="cost" placeholder="Enter Cost (Rs)" min="0" required>
                <input type="submit" name="submit" value="Update">
            </fieldset>
        </form>
    </div>

    <!-- PHP Logic -->
    <?php
    if (isset($_POST["submit"])) {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "Petshop_management";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $id = $_POST["id"];
        $category = $_POST["category"];
        $breed = $_POST["breed"];
        $weight = $_POST["weight"];
        $height = $_POST["height"];
        $age = $_POST["age"];
        $fur = $_POST["fur"];
        $cost = $_POST["cost"];

        $queryCheck = "SELECT COUNT(*) FROM pets WHERE pet_id='$id'";
        $resultCheck = mysqli_query($conn, $queryCheck);
        $rowCount = mysqli_fetch_row($resultCheck);

        if ($rowCount[0] == 1) {
            $sql = "UPDATE pets SET pet_category='$category', cost='$cost' WHERE pet_id='$id';
                    UPDATE animals SET breed='$breed', weight='$weight', height='$height', age='$age', fur='$fur' WHERE pet_id='$id'";
            if ($conn->multi_query($sql) === TRUE) {
                echo "<script>alert('Record with ID $id updated successfully!');</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "<script>alert('Pet ID not found. Please try again!');</script>";
        }

        $conn->close();
    }
    ?>
</body>
</html>
