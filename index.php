<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ギャラクシーツアー｜日本旅行・ホリデーパッケージ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="日本国内旅行・ホリデーパッケージの予約ならギャラクシーツアー。安心・快適な旅行体験をご提供します。">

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
    

    <link rel="icon" type="image/jpg" href="d3.jpg">


    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>

        /* =========================
   Global Styles
   ========================= */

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
            padding: 14px 20px;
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

body {
    margin: 0;
    font-family: 'Noto Sans JP', sans-serif;
    background-color: #f9fbfd;
    color: #222;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 20px 16px;
}

a {
    text-decoration: none;
    color: inherit;
}

/* =========================
   Hero Section
   ========================= */

.hero-section {
    position: relative;
    min-height: 90vh;
    background-image: url('banner1.jpg');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    color: #fff;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        rgba(15, 32, 39, 0.75),
        rgba(44, 83, 100, 0.75)
    );
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 720px;
}

.hero-content h1 {
    font-size: 48px;
    line-height: 1.3;
    margin-bottom: 18px;
}

.hero-content p {
    font-size: 17px;
    line-height: 1.8;
    margin-bottom: 32px;
}

.hero-buttons {
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
}

.btn-primary {
    background: #ffd166;
    color: #222;
    padding: 14px 28px;
    border-radius: 30px;
}

.btn-secondary {
    border: 1px solid #fff;
    padding: 14px 28px;
    border-radius: 30px;
}

/* =========================
   Responsive
   ========================= */

@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 34px;
    }

    .hero-content p {
        font-size: 15px;
    }
}



/* =========================
   Holiday Packages Section
   ========================= */

.packages-section {
    padding: 80px 0;
    background-color: #ffffff;
}

.section-header {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 50px;
}

.section-header h2 {
    font-size: 36px;
    margin-bottom: 12px;
}

.section-header p {
    font-size: 16px;
    line-height: 1.8;
    color: #555;
}

.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 28px;
}

.package-card {
    background: #f9fbfd;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.package-card:hover {
    transform: translateY(-6px);
}

.package-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.package-content {
    padding: 22px;
}

.package-content h3 {
    font-size: 20px;
    margin-bottom: 10px;
}

.package-content p {
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 16px;
    color: #555;
}

.package-content .price {
    display: block;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 14px;
}

.btn-primary.small {
    padding: 10px 20px;
    font-size: 14px;
}

/* Note */
.packages-note {
    text-align: center;
    margin-top: 28px;
    font-size: 13px;
    color: #666;
}

/* =========================
   Responsive
   ========================= */

@media (max-width: 768px) {
    .section-header h2 {
        font-size: 30px;
    }
}



/* =========================
   Booking / Inquiry Form
   ========================= */

.booking-section {
    padding: 80px 0;
    background-color: #f9fbfd;
}

.booking-form {
    max-width: 620px;
    margin: auto;
    background: #ffffff;
    padding: 36px;
    border-radius: 14px;
    box-shadow: 0 10px 26px rgba(0,0,0,0.08);
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 14px;
    margin-bottom: 6px;
    font-weight: 500;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #2c5364;
}

.booking-form button {
    margin-top: 10px;
}

.form-note {
    font-size: 12px;
    color: #666;
    margin-top: 12px;
}

/* Success Message */

.success-message {
    max-width: 620px;
    margin: auto;
    background: #eaf6f0;
    border: 1px solid #b6e2cd;
    padding: 36px;
    border-radius: 14px;
    text-align: center;
}

.success-message h3 {
    margin-bottom: 10px;
    color: #207561;
}

.success-message p {
    font-size: 14px;
    color: #333;
}

/* =========================
   Responsive
   ========================= */

@media (max-width: 768px) {
    .booking-form,
    .success-message {
        padding: 26px;
    }
}



/* =========================
   Popular Destinations
   ========================= */

.destinations-section {
    padding: 80px 0;
    background-color: #f9fbfd;
}

.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 26px;
}

.destination-card {
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.destination-card:hover {
    transform: translateY(-6px);
}

.destination-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.destination-info {
    padding: 22px;
}

.destination-info h3 {
    font-size: 20px;
    margin-bottom: 10px;
}

.destination-info p {
    font-size: 14px;
    line-height: 1.7;
    color: #555;
}

/* =========================
   Responsive
   ========================= */

@media (max-width: 768px) {
    .destination-card img {
        height: 200px;
    }
}



/* =========================
   Why Choose Galaxy Tours
   ========================= */

.why-section {
    padding: 80px 0;
    background-color: #ffffff;
}

.why-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 26px;
}

.why-card {
    background: #f9fbfd;
    border-radius: 14px;
    padding: 32px 26px;
    text-align: center;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.why-card:hover {
    transform: translateY(-6px);
}

.why-icon {
    font-size: 36px;
    margin-bottom: 14px;
}

.why-card h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.why-card p {
    font-size: 14px;
    line-height: 1.7;
    color: #555;
}

/* =========================
   Responsive
   ========================= */

@media (max-width: 768px) {
    .why-card {
        padding: 26px 20px;
    }
}



/* =========================
   About Us Section
   ========================= */

.about-section {
    padding: 80px 0;
    background-color: #f9fbfd;
}

.about-content {
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
}

.about-text {
    flex: 1;
    min-width: 280px;
}

.about-text p {
    font-size: 15px;
    line-height: 1.8;
    margin-bottom: 16px;
    color: #555;
}

.about-text a {
    color: #2c5364;
    text-decoration: underline;
}

.about-image {
    flex: 1;
    min-width: 280px;
}

.about-image img {
    width: 100%;
    border-radius: 14px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
}

/* =========================
   Responsive
   ========================= */

@media (max-width: 768px) {
    .about-content {
        flex-direction: column;
    }
}



/* =========================
   Testimonials / Trust Section
   ========================= */

.testimonials-section {
    padding: 80px 0;
    background-color: #ffffff;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 28px;
    margin-bottom: 50px;
}

.testimonial-card {
    background: #f9fbfd;
    border-radius: 14px;
    padding: 26px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-6px);
}

.testimonial-text p {
    font-size: 14px;
    line-height: 1.7;
    color: #555;
    margin-bottom: 12px;
}

.testimonial-author {
    font-weight: 600;
    font-size: 13px;
    color: #222;
}

/* Trust badges */
.trust-badges {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
}

.trust-badges img {
    max-width: 100px;
    height: auto;
}

/* Responsive */
@media (max-width: 768px) {
    .testimonials-grid {
        gap: 20px;
    }

    .trust-badges img {
        max-width: 80px;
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

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <h1>日本と世界をつなぐ、上質な旅体験</h1>
        <p>
            ギャラクシーツアーは、日本国内旅行から海外ホリデーパッケージまで、
            安心・快適な旅行プランをご提供します。
        </p>

        <div class="hero-buttons">
            <a href="plans.php" class="btn-primary">旅行パッケージを見る</a>
            <a href="contact.php" class="btn-secondary">今すぐ予約</a>
        </div>
    </div>
</section>

<!-- HOLIDAY PACKAGES -->
<section class="packages-section">
    <div class="container">

        <div class="section-header">
            <h2>日本旅行パッケージ</h2>
            <p>
                日本各地の魅力を楽しめる、安心で分かりやすい旅行プランをご用意しています。
            </p>
        </div>

        <div class="packages-grid">

            <!-- Package 1 -->
            <div class="package-card">
                <img src="package1.jpg" alt="東京観光パッケージ">
                <div class="package-content">
                    <h3>東京シティツアー 3日間</h3>
                    <p>
                        東京の主要観光スポットを巡る、初めての方にもおすすめのプランです。
                    </p>
                    <span class="price">¥68,000〜</span>
                    <a href="contact.php" class="btn-primary small">詳細・予約</a>
                </div>
            </div>

            <!-- Package 2 -->
            <div class="package-card">
                <img src="package2.jpg" alt="京都旅行パッケージ">
                <div class="package-content">
                    <h3>京都・奈良 4日間</h3>
                    <p>
                        歴史ある寺院や街並みをゆったり楽しめる文化体験型ツアーです。
                    </p>
                    <span class="price">¥92,000〜</span>
                    <a href="contact.php" class="btn-primary small">詳細・予約</a>
                </div>
            </div>

            <!-- Package 3 -->
            <div class="package-card">
                <img src="package3.jpg" alt="北海道旅行パッケージ">
                <div class="package-content">
                    <h3>北海道自然満喫 5日間</h3>
                    <p>
                        大自然と新鮮なグルメを楽しめる、季節限定の人気プランです。
                    </p>
                    <span class="price">¥128,000〜</span>
                    <a href="contact.php" class="btn-primary small">詳細・予約</a>
                </div>
            </div>

        </div>

        <div class="packages-note">
            <p>
                ※ 表示価格は目安です。出発日・宿泊施設・交通手段により変動します。
            </p>
        </div>

    </div>
</section>

<!-- Booking FOrm -->
<?php
// Booking / Inquiry Form - ギャラクシーツアー

$successMessage = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple sanitization (Ads-safe, no aggressive handling)
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $package = htmlspecialchars(trim($_POST['package'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if ($name && $email && $phone) {
        $successMessage = true;
    }
}
?>

<section class="booking-section">
    <div class="container">

        <div class="section-header">
            <h2>旅行予約・お問い合わせ</h2>
            <p>
                ご希望の旅行内容について、お気軽にお問い合わせください。
            </p>
        </div>

        <?php if ($successMessage): ?>
            <div class="success-message">
                <h3>お問い合わせありがとうございます</h3>
                <p>
                    内容を確認のうえ、担当者より順次ご連絡いたします。
                </p>
            </div>
        <?php else: ?>

        <form method="post" class="booking-form">

            <div class="form-group">
                <label>お名前</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>メールアドレス</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>電話番号</label>
                <input type="tel" name="phone" required>
            </div>

            <div class="form-group">
                <label>ご希望のパッケージ</label>
                <select name="package">
                    <option value="">選択してください</option>
                    <option>東京シティツアー 3日間</option>
                    <option>京都・奈良 4日間</option>
                    <option>北海道自然満喫 5日間</option>
                </select>
            </div>

            <div class="form-group">
                <label>お問い合わせ内容</label>
                <textarea name="message" rows="4"></textarea>
            </div>

            <button type="submit" class="btn-primary">
                送信する
            </button>

            <p class="form-note">
                ※ ご入力いただいた情報は、お問い合わせ対応の目的以外には使用しません。
            </p>

        </form>

        <?php endif; ?>

    </div>
</section>

<!-- POPULAR DESTINATIONS -->
<section class="destinations-section">
    <div class="container">

        <div class="section-header">
            <h2>人気の観光地（日本）</h2>
            <p>
                日本各地で多くの旅行者に選ばれている、定番かつ魅力的な観光エリアをご紹介します。
            </p>
        </div>

        <div class="destinations-grid">

            <!-- Destination 1 -->
            <div class="destination-card">
                <img src="d1.jpg" alt="東京">
                <div class="destination-info">
                    <h3>東京</h3>
                    <p>
                        近代都市と伝統文化が融合した、日本を代表する大都市。
                        ショッピング・グルメ・観光を幅広く楽しめます。
                    </p>
                </div>
            </div>

            <!-- Destination 2 -->
            <div class="destination-card">
                <img src="d2.jpg" alt="京都">
                <div class="destination-info">
                    <h3>京都</h3>
                    <p>
                        歴史ある寺院や町並みが残る、日本文化を深く感じられる人気エリアです。
                    </p>
                </div>
            </div>

            <!-- Destination 3 -->
            <div class="destination-card">
                <img src="d3.jpg" alt="大阪">
                <div class="destination-info">
                    <h3>大阪</h3>
                    <p>
                        活気ある街並みと豊かな食文化で知られる、親しみやすい都市です。
                    </p>
                </div>
            </div>

            <!-- Destination 4 -->
            <div class="destination-card">
                <img src="d4.jpg" alt="北海道">
                <div class="destination-info">
                    <h3>北海道</h3>
                    <p>
                        四季折々の自然と広大な景色を楽しめる、国内屈指のリゾートエリアです。
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section">
    <div class="container">

        <div class="section-header">
            <h2>ギャラクシーツアーが選ばれる理由</h2>
            <p>
                お客様に安心してご利用いただくため、私たちは基本を大切にしたサービスを提供しています。
            </p>
        </div>

        <div class="why-grid">

            <!-- Reason 1 -->
            <div class="why-card">
                <div class="why-icon">🗾</div>
                <h3>日本旅行に特化</h3>
                <p>
                    日本国内旅行を中心に、各地域の特性を活かした
                    バランスの良い旅行プランをご提案します。
                </p>
            </div>

            <!-- Reason 2 -->
            <div class="why-card">
                <div class="why-icon">🤝</div>
                <h3>丁寧で分かりやすい対応</h3>
                <p>
                    初めての方でも安心してご相談いただけるよう、
                    分かりやすい説明を心がけています。
                </p>
            </div>

            <!-- Reason 3 -->
            <div class="why-card">
                <div class="why-icon">📅</div>
                <h3>柔軟な旅行プラン</h3>
                <p>
                    出発日や日程、ご要望に応じて、
                    無理のない旅行スケジュールをご案内します。
                </p>
            </div>

            <!-- Reason 4 -->
            <div class="why-card">
                <div class="why-icon">🔒</div>
                <h3>安心・安全を重視</h3>
                <p>
                    旅行中も安心してお過ごしいただけるよう、
                    信頼性を重視したサービス体制を整えています。
                </p>
            </div>

        </div>

    </div>
</section>

<!-- About Us -->
<section class="about-section">
    <div class="container">

        <div class="section-header">
            <h2>会社案内</h2>
            <p>
                ギャラクシーツアーは、日本国内および海外旅行の安心で快適な
                ホリデーパッケージを提供する旅行会社です。
            </p>
        </div>

        <div class="about-content">

            <div class="about-text">
                <p>
                    当社は旅行業界での経験豊富なスタッフが、お客様一人ひとりの
                    ご希望に合わせたプランを提案しています。信頼性と安全性を第一に、
                    快適で思い出に残る旅行体験を提供いたします。
                </p>

                <p>
                    所在地：第2林ビル 20, Dai 2 Hayashi, Building 1F/2F,<br>
                    １丁目-８-２０ 北品川 品川区 東京都 140-0001
                </p>

                <p>
                    電話番号：<a href="tel:0368228779">03-6822-8779</a>
                </p>
            </div>

            <div class="about-image">
                <img src="about.jpg" alt="ギャラクシーツアー会社写真">
            </div>

        </div>

    </div>
</section>

<!-- Testimonial -->
<section class="testimonials-section">
    <div class="container">

        <div class="section-header">
            <h2>お客様の声</h2>
            <p>
                ギャラクシーツアーをご利用いただいたお客様の感想をご紹介します。
            </p>
        </div>

        <div class="testimonials-grid">

            <!-- Testimonial 1 -->
            <div class="testimonial-card">
                <div class="testimonial-text">
                    <p>
                        東京旅行パッケージを利用しました。初めての東京でも安心して楽しめました。スタッフの対応も丁寧で助かりました。
                    </p>
                </div>
                <div class="testimonial-author">
                    <strong>山田 太郎</strong> - 東京都
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card">
                <div class="testimonial-text">
                    <p>
                        京都・奈良の文化体験ツアーに参加。寺院巡りや食文化を満喫でき、思い出に残る旅行になりました。
                    </p>
                </div>
                <div class="testimonial-author">
                    <strong>佐藤 花子</strong> - 京都府
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card">
                <div class="testimonial-text">
                    <p>
                        北海道の自然満喫プランで家族旅行。大自然と美味しい食事を楽しめ、子供たちも大満足でした。
                    </p>
                </div>
                <div class="testimonial-author">
                    <strong>鈴木 一郎</strong> - 北海道
                </div>
            </div>

        </div>
    </div>
</section>

<footer style="background:#0f2027;color:#ddd;">
    <div class="container" style="padding:50px 16px;">

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:30px;">

            <!-- About -->
            <div>
                <h3 style="color:#fff;">ギャラクシーツアー</h3>
                <p style="font-size:14px;line-height:1.7;">
                    日本国内および海外旅行のホリデーパッケージを専門に扱う旅行会社です。
                    安心・安全・高品質な旅行体験を提供します。
                </p>
            </div>

            <!-- Links -->
            <div>
                <h4 style="color:#fff;">クイックリンク</h4>
                <ul style="list-style:none;padding:0;font-size:14px;">
                    <li><a href="privacy-policy.php">プライバシーポリシー</a></li>
                    <li><a href="terms.php">利用規約</a></li>
                    <li><a href="refund.php">キャンセルポリシー</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 style="color:#fff;">会社情報</h4>
                <p style="font-size:14px;">
                    所在地：<br>
                    第2林ビル 20, Dai 2 Hayashi, Building 1F/2F,<br>
                    １丁目-８-２０ 北品川 品川区 東京都 140-0001
                </p>
                <p style="font-size:14px;">
                    電話番号：<br>
                    <a href="tel:0368228779">03-6822-8779</a>
                </p>
            </div>

        </div>

        <hr style="border:0;border-top:1px solid #2c5364;margin:30px 0;">

        <p style="text-align:center;font-size:13px;">
            © <?php echo date('Y'); ?> ギャラクシーツアー. All Rights Reserved.
        </p>

    </div>
</footer>
</body>
</html>
