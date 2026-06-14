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
    <title>Update Product</title>
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', Arial, sans-serif;
            background: linear-gradient(to right, #1e293b, #334155);
            color: #f1f5f9;
        }

        .topnav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, #ff6347, #e63946);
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
            background-color: #ef4444;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s ease;
        }

        .topnav .logout-btn:hover {
            background-color: #dc2626;
        }

        .form-container {
            margin: 80px auto;
            width: 90%;
            max-width: 800px;
            background: #334155;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .form-container h1 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #ff6347;
            text-transform: uppercase;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, select, button {
            padding: 10px 12px;
            margin: 8px 0;
            border: 1px solid #ff6347;
            border-radius: 5px;
            font-size: 14px;
            background-color: #475569;
            color: #f1f5f9;
        }

        input[type="submit"], button {
            background-color: #ff6347;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover, button:hover {
            background-color: #ff6347;
        }

        input::placeholder {
            color: #bbb;
        }

        select {
            appearance: none;
        }

        .back-btn {
            display: inline-block;
            margin: 20px 0;
            background-color: #ef4444;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
        }

        .back-btn:hover {
            background-color: #dc2626;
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
        <h1>Update Product</h1>

        <form method="post" action="">
            <fieldset>
                <input type="text" name="id" placeholder="Enter Product ID" required>
                <input type="text" name="name" placeholder="Enter Product Name" required>
                <input type="text" name="type" placeholder="Enter Product Type" required>
                <input type="number" name="cost" placeholder="Enter Cost (Rs)" min="0" required>
                <input type="text" name="belong" placeholder="Enter Pet Category" required>
                <input type="submit" name="submit" value="Update">
            </fieldset>
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "Petshop_management";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $id = $_POST["id"];
        $name = $_POST["name"];
        $type = $_POST["type"];
        $cost = $_POST["cost"];
        $belong = $_POST["belong"];

        $query = "SELECT COUNT(*) FROM pet_products WHERE pp_id = '$id'";
        $result = $conn->query($query);
        $row = $result->fetch_row();

        if ($row[0] == 1) {
            $sql = "UPDATE pet_products SET pp_name='$name', pp_type='$type', cost='$cost', belongs_to='$belong' WHERE pp_id='$id'";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='text-align:center; color:#34d399;'>Product updated successfully!</p>";
            } else {
                echo "<p style='text-align:center; color:#f87171;'>Error: " . $conn->error . "</p>";
            }
        } else {
            echo "<p style='text-align:center; color:#f87171;'>Product ID not found.</p>";
        }

        $conn->close();
    }
    ?>
</body>
</html>
