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
    <title>Update Sales Details</title>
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
            background: linear-gradient(to right, #fe8b44, #e65f06);
            padding: 15px 30px;
            color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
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
            color: #e65f06;
            text-transform: uppercase;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, button {
            padding: 10px 12px;
            margin: 8px 0;
            border: 1px solid #e65f06;
            border-radius: 5px;
            font-size: 14px;
            background-color: #475569;
            color: #f1f5f9;
        }

        input[type="submit"] {
            background-color: #e65f06;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #d85506;
        }

        input::placeholder {
            color: #bbb;
        }

        .message-container {
            position: fixed;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #34d399;
            color: #fff;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.1);
            font-size: 16px;
            display: none;
            transition: opacity 0.5s ease;
        }

        .message-container.error {
            background-color: #e65f06;
        }

        .message-container.show {
            display: block;
            opacity: 1;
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
        <h1>Update Sales Details</h1>

        <form method="post" action="">
            <fieldset>
                <input type="text" name="id" placeholder="Enter Sales ID (to update)" required>
                <input type="text" name="csid" placeholder="Enter Customer ID" required>
                <input type="date" name="date" required>
                <input type="number" name="total" placeholder="Enter Total Amount" required>
                <input type="submit" name="submit" value="Update Sales">
            </fieldset>
        </form>
    </div>

    <!-- Success/Error Message Container -->
    <div id="message-container" class="message-container"></div>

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
        $csid = $_POST["csid"];
        $date = $_POST["date"];
        $total = $_POST["total"];

        $sql = "UPDATE sales_details SET cs_id='$csid', date='$date', total='$total' WHERE sd_id='$id'";

        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                $message = "Sales details updated successfully!";
                $type = "success";
            } else {
                $message = "No record found with the given Sales ID.";
                $type = "error";
            }
        } else {
            $message = "Error: " . $conn->error;
            $type = "error";
        }

        $conn->close();

        echo "<script>
                var messageContainer = document.getElementById('message-container');
                messageContainer.className = 'message-container show ' + '$type';
                messageContainer.textContent = '$message';

                setTimeout(function() {
                    messageContainer.classList.remove('show');
                }, 5000);
              </script>";
    }
    ?>
</body>
</html>
