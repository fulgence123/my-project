<?php
// Handle form submission
$successMsg = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($message)) {
        $successMsg = "Greeting Sent Successfully!<br><strong>Name:</strong> $name<br><strong>Message:</strong> $message";
    } else {
        $errorMsg = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Greeting Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 15px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        #errorMsg {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
        #successMsg {
            color: green;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Send a Greeting to Your Teacher</h2>

        <?php if ($successMsg): ?>
            <p id="successMsg"><?php echo $successMsg; ?></p>
            <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Back to form</a>
        <?php else: ?>
            <form id="greetingForm" method="POST" action="" onsubmit="return validateForm()">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your name">

                <label for="message">Your Message:</label>
                <textarea id="message" name="message" placeholder="Write your greeting"></textarea>

                <button type="submit">Send Greeting</button>
            </form>
            <p id="errorMsg"><?php echo $errorMsg; ?></p>
        <?php endif; ?>
    </div>

    <script>
        function validateForm() {
            const name = document.getElementById('name').value.trim();
            const message = document.getElementById('message').value.trim();
            const errorMsg = document.getElementById('errorMsg');

            if(name === '' || message === '') {
                errorMsg.textContent = 'Please fill in both fields.';
                return false;
            }

            if(name.length < 2) {
                errorMsg.textContent = 'Name must be at least 2 characters.';
                return false;
            }

            errorMsg.textContent = '';
            return true;
        }
    </script>
</body>
</html>
