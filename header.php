<?php
// header.php
?>
<!DOCTYPE html>
<html lang="ja">
<head>

    <!-- Basic Meta -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Safe Title & Description -->
    <title>ギャラクシーツアー｜日本国内・海外旅行パッケージ専門</title>
    <meta name="description" content="ギャラクシーツアーは、日本国内旅行・海外旅行の安心・高品質なホリデーパッケージを提供する旅行会社です。">
    <meta name="keywords" content="日本旅行, ホリデーパッケージ, 旅行予約, ギャラクシーツアー">

    <!-- Favicon -->
    <link rel="icon" href="/assets/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="about.css">
    <link rel="stylesheet" href="plan.css">
    <link rel="stylesheet" href="destinations.css">
    <link rel="stylesheet" href="contact.css">

    <link rel="icon" type="image/jpg" href="d3.jpg">


    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <style>
        body {
            margin: 0;
            font-family: 'Noto Sans JP', sans-serif;
            background-color: #f9fbfd;
            color: #222;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 16px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
        }

        .logo {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        nav ul {
            display: flex;
            gap: 22px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            font-size: 15px;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        nav ul li a:hover {
            opacity: 0.8;
        }

        /* Mobile Menu */
        .menu-toggle {
            display: none;
            font-size: 22px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            nav ul {
                display: none;
                flex-direction: column;
                background: #203a43;
                position: absolute;
                top: 64px;
                right: 0;
                width: 100%;
                padding: 20px;
            }

            nav ul.show {
                display: flex;
            }

            .menu-toggle {
                display: block;
            }
        }
    </style>

</head>
<body>

<header>
    <div class="container header-top">
        <div class="logo">ギャラクシーツアー</div>

        <div class="menu-toggle" onclick="toggleMenu()">☰</div>

        <nav>
            <ul id="navMenu">
                <li><a href="index.php">ホーム</a></li>
                <li><a href="about.php">会社案内</a></li>
                <li><a href="plans.php">旅行パッケージ</a></li>
                <li><a href="destinations.php">人気観光地</a></li>
                <li><a href="contact.php">旅行予約・お問い合わせ</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
function toggleMenu() {
    document.getElementById('navMenu').classList.toggle('show');
}
</script>

