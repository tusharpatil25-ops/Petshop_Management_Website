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
    <title>Update Bird</title>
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
            background: linear-gradient(to right, #3b82f6, #1d4ed8);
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
            color: #3b82f6;
            text-transform: uppercase;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, select, button {
            padding: 10px 12px;
            margin: 8px 0;
            border: 1px solid #3b82f6;
            border-radius: 5px;
            font-size: 14px;
            background-color: #475569;
            color: #f1f5f9;
        }

        input[type="submit"] {
            background-color: #3b82f6;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1d4ed8;
        }

        input::placeholder {
            color: #bbb;
        }

        select {
            appearance: none;
        }

        fieldset {
            border: none;
            margin: 0;
            padding: 0;
        }

        button {
            background-color: #3b82f6;
            color: #fff;
            border: none;
            cursor: pointer;
            padding: 10px 20px;
            border-radius: 5px;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        /* Styling for the success message */
        .success-message {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #4caf50;
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            font-size: 16px;
            display: none;
            z-index: 9999;
        }

        .error-message {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #f44336;
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            font-size: 16px;
            display: none;
            z-index: 9999;
        }
    </style>

    <script>
        function updateNoiseInput() {
            var noiseSelect = document.getElementById("noise-select");
            var noiseInput = document.getElementById("noise-input");
            noiseInput.value = noiseSelect.value; // Update input with selected value
        }

        // Function to show success or error message
        function showMessage(type, message) {
            var messageBox = document.createElement('div');
            messageBox.classList.add(type === 'error' ? 'error-message' : 'success-message');
            messageBox.innerText = message;
            document.body.appendChild(messageBox);

            // Display message box
            messageBox.style.display = 'block';

            setTimeout(function() {
                messageBox.style.display = 'none';
                document.body.removeChild(messageBox);
            }, 5000);
        }
    </script>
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
        <h1>Update Bird Details</h1>

        <!-- Form to update bird details -->
        <form method="post" action="birdsupdate.php">
            <fieldset>
                <input type="text" name="id" placeholder="Enter Pet ID" required>
                <input type="text" name="category" placeholder="Enter Pet Category" required>
                <input type="text" name="type" placeholder="Enter Bird Type" required>

                <!-- Noise Level Dropdown and Input Field -->
                <div style="position: relative; width: 100%; margin: 8px 0;">
                    <select id="noise-select" name="noise" style="width: 100%;" required onchange="updateNoiseInput()">
                        <option value="">Select Noise Level</option>
                        <option value="Low">Low</option>
                        <option value="Moderate">Moderate</option>
                        <option value="High">High</option>
                    </select>
                </div>
                
                <input type="number" name="cost" placeholder="Enter Cost (Rs)" min="0" required>

                <input type="submit" name="submit" value="Update">
            </fieldset>
        </form>
    </div>

    <!-- PHP Logic for Handling Update -->
    <?php
    if (isset($_POST["submit"])) {
        // Database connection details
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "Petshop_management";

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Getting values from the form
        $id = $_POST["id"];
        $category = $_POST["category"];
        $type = $_POST["type"];
        $noise = $_POST["noise"]; // Use the noise value from the dropdown
        $cost = $_POST["cost"];

        // Check if pet exists
        $Query2 = "SELECT count(*) FROM pets WHERE pet_id='$id'";
        $Execute = mysqli_query($conn, $Query2);
        $count = mysqli_fetch_row($Execute);

        // If pet exists, update the details
        if ($count[0] == 1) {
            $sql = "UPDATE pets SET pet_category='$category', cost='$cost' WHERE pet_id='$id';
                    UPDATE birds SET type='$type', noise='$noise' WHERE pet_id='$id'";

            if ($conn->multi_query($sql) === TRUE) {
                echo "<script>showMessage('success', 'Pet with ID " . $id . " updated successfully!');</script>";
            } else {
                echo "<script>showMessage('error', 'Error: " . $conn->error . "');</script>";
            }
        } else {
            echo "<script>showMessage('error', 'Pet ID not found');</script>";
        }

        $conn->close();
    }
    ?>
</body>
</html>
