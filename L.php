<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Love ❤️</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #ff758c, #ff7eb3);
            text-align: center;
            color: white;
        }
        .container {
            margin-top: 100px;
        }
        h1 {
            font-size: 50px;
        }
        p {
            font-size: 20px;
        }
        button {
            padding: 15px 30px;
            font-size: 18px;
            background: white;
            color: #ff4b7d;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #ff4b7d;
            color: white;
        }
        .hidden {
            display: none;
            margin-top: 20px;
            font-size: 22px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💖 Hello My Love 💖</h1>
    <p><?php echo "You are the most beautiful part of my life 💕"; ?></p>

    <button onclick="showMessage()">Click for Surprise 🎁</button>

    <div id="message" class="hidden">
        <?php
            echo "I Love You Forever ❤️<br>";
            echo "You are my happiness, my world 🌍";
        ?>
    </div>
</div>

<script>
function showMessage() {
    document.getElementById("message").style.display = "block";
}
</script>

</body>
</html>
