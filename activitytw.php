<?php
// Handle form submission
$height = $weight = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $height = $_POST['height'] ?? "";
    $weight = $_POST['weight'] ?? "";

    // You can save to DB or session here
    // $_SESSION['height'] = $height;
    // $_SESSION['weight'] = $weight;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily5 - Height & Weight</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #333;
        }

        /* HEADER */
        header {
            background: #fff;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1a73e8;
        }

        nav a {
            margin-left: 25px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }

        nav a.login {
            border: 1px solid #ccc;
            padding: 6px 14px;
            border-radius: 3px;
        }

        /* MAIN */
        .container {
            max-width: 600px;
            margin: 80px auto;
            text-align: left;
        }

        .container h2 {
            color: #1a73e8;
            margin-bottom: 30px;
        }

        .field {
            margin-bottom: 20px;
            position: relative;
        }

        select {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            font-size: 15px;
            appearance: none;
            background: #fff;
        }

        .field::after {
            content: "▼";
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            pointer-events: none;
        }

        .next-btn {
            margin-top: 40px;
        }

        .next {
            background: linear-gradient(to right, #7b1fa2, #d81b60);
            color: #fff;
            border: none;
            padding: 14px 60px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 3px;
        }

        /* FOOTER */
        footer {
            margin-top: 120px;
            background: #111;
            color: #ccc;
            padding: 40px 0;
            text-align: center;
        }

        footer a {
            color: #ccc;
            margin: 0 10px;
            font-size: 13px;
            text-decoration: none;
        }

        .copyright {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">DAILY5</div>
    <nav>
        <a href="#">ABOUT</a>
        <a href="#">CHALLENGE SOMEONE YOU LOVE</a>
        <a href="#" class="login">LOGIN</a>
    </nav>
</header>

<div class="container">
    <h2>Tell us about your height and weight?</h2>

    <form method="POST" onsubmit="return validateForm()">
        <div class="field">
            <select name="height" id="height">
                <option value="">Height</option>
                <?php
                for ($i = 140; $i <= 210; $i++) {
                    echo "<option value='$i'>$i cm</option>";
                }
                ?>
            </select>
        </div>

        <div class="field">
            <select name="weight" id="weight">
                <option value="">Weight</option>
                <?php
                for ($i = 40; $i <= 150; $i++) {
                    echo "<option value='$i'>$i kg</option>";
                }
                ?>
            </select>
        </div>

        <div class="next-btn">
            <a href="select.php" class="next">NEXT</a>
        </div>
    </form>

    <?php if ($height && $weight): ?>
        <p style="margin-top:20px;color:green;">
            Height: <strong><?= htmlspecialchars($height) ?> cm</strong>,
            Weight: <strong><?= htmlspecialchars($weight) ?> kg</strong>
        </p>
    <?php endif; ?>
</div>

<footer>
    <div>
        <a href="#">HOME</a> |
        <a href="#">ABOUT</a> |
        <a href="#">HOW IT WORKS</a> |
        <a href="#">PRICING</a> |
        <a href="#">TERMS OF SERVICES</a> |
        <a href="#">PRIVACY POLICY</a> |
        <a href="#">CONTACT</a>
    </div>

    <div class="copyright">
        COPYRIGHT 2015, ALL RIGHT RESERVED
    </div>
</footer>

<script>
function validateForm() {
    const height = document.getElementById('height').value;
    const weight = document.getElementById('weight').value;

    if (!height || !weight) {
        alert("Please select both height and weight");
        return false;
    }
    return true;
}
</script>

</body>
</html>
