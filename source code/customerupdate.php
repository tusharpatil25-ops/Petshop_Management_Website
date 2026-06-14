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
    <title>Update Customer</title>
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
            background: linear-gradient(to right, #f258c4, #cc1a85);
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
            background-color: #cc1a85;
            border: 2px solid #f258c4;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .topnav .logout-btn:hover {
            background-color: #b11372;
            border-color: #fff;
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
            color: #f258c4;
            text-transform: uppercase;
        }

        .message {
            background-color: #28a745;
            color: #fff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 18px;
            text-align: center;
            display: none; /* Initially hidden */
        }

        .error-message {
            background-color: #dc3545;
            color: #fff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 18px;
            text-align: center;
            display: none; /* Initially hidden */
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, button {
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #f258c4;
            border-radius: 5px;
            font-size: 16px;
            background-color: #444;
            color: #fff;
        }

        input[type="submit"] {
            background-color: #f258c4;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #cc1a85;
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
            <a href="home.php">
                <img src="ic_add_pet.png" alt="Logo">
            </a>
        </div>
        <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>

    <!-- Form Container -->
    <div class="form-container">
        <h1>Update Customer</h1>

        <!-- Success and Error Messages -->
        <div class="message" id="successMessage">Customer updated successfully!</div>
        <div class="error-message" id="errorMessage">Error: Customer ID not found.</div>

        <!-- Update Form -->
        <form method="post" action="customerupdate.php">
            <fieldset>
                <input type="text" name="id" placeholder="Enter Customer ID" required>
                <input type="text" name="fname" placeholder="Enter First Name" required>
                <input type="text" name="minit" placeholder="Enter Middle Name" required>
                <input type="text" name="lname" placeholder="Enter Last Name" required>
                <input type="text" name="address" placeholder="Enter Address" required>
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
        $fname = $_POST["fname"];
        $minit = $_POST["minit"];
        $lname = $_POST["lname"];
        $address = $_POST["address"];

        $query = "SELECT COUNT(*) FROM customer WHERE cs_id = '$id'";
        $result = $conn->query($query);
        $row = $result->fetch_row();

        if ($row[0] == 1) {
            $updateQuery = "UPDATE customer SET cs_fname = '$fname', cs_minit = '$minit', cs_lname = '$lname', cs_address = '$address' WHERE cs_id = '$id'";
            if ($conn->query($updateQuery) === TRUE) {
                echo "<script>
                        document.getElementById('successMessage').style.display = 'block';
                      </script>";
            } else {
                echo "<script>
                        document.getElementById('errorMessage').innerText = 'Error updating customer!';
                        document.getElementById('errorMessage').style.display = 'block';
                      </script>";
            }
        } else {
            echo "<script>
                    document.getElementById('errorMessage').innerText = 'Customer ID not found!';
                    document.getElementById('errorMessage').style.display = 'block';
                  </script>";
        }

        $conn->close();
    }
    ?>
</body>
</html>
