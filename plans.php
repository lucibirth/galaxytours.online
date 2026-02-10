<?php
// packages.php - ギャラクシーツアー 旅行パッケージページ
include 'header.php';
?>

<!-- HERO SECTION FOR PACKAGES PAGE -->
<section class="packages-hero">
    <div class="container">
        <h1>日本旅行パッケージ</h1>
        <p>各地の魅力を楽しめる安心で分かりやすい旅行プランをご用意しています。</p>
    </div>
</section>

<!-- SECTION 1: FEATURED PACKAGES -->
<section class="featured-packages">
    <div class="container">
        <h2>おすすめパッケージ</h2>
        <div class="packages-grid">

            <!-- Package 1 -->
            <div class="package-card">
                <img src="package1.jpg" alt="東京観光パッケージ">
                <div class="package-content">
                    <h3>東京シティツアー 3日間</h3>
                    <p>東京の主要観光スポットを巡る、初めての方にもおすすめのプランです。</p>
                    <span class="price">¥68,000〜</span>
                    <a href="contact.php" class="btn-primary small">詳細・予約</a>
                </div>
            </div>

            <!-- Package 2 -->
            <div class="package-card">
                <img src="package2.jpg" alt="京都旅行パッケージ">
                <div class="package-content">
                    <h3>京都・奈良 4日間</h3>
                    <p>歴史ある寺院や街並みをゆったり楽しめる文化体験型ツアーです。</p>
                    <span class="price">¥92,000〜</span>
                    <a href="contact.php" class="btn-primary small">詳細・予約</a>
                </div>
            </div>

            <!-- Package 3 -->
            <div class="package-card">
                <img src="package3.jpg" alt="北海道旅行パッケージ">
                <div class="package-content">
                    <h3>北海道自然満喫 5日間</h3>
                    <p>大自然と新鮮なグルメを楽しめる、季節限定の人気プランです。</p>
                    <span class="price">¥128,000〜</span>
                    <a href="contact.php" class="btn-primary small">詳細・予約</a>
                </div>
            </div>

        </div>
        <p class="packages-note">※ 表示価格は目安です。出発日・宿泊施設・交通手段により変動します。</p>
    </div>
</section>

<!-- SECTION 2: WHY CHOOSE THIS PACKAGE -->
<section class="package-benefits">
    <div class="container">
        <h2>パッケージの特長</h2>
        <ul>
            <li>観光地の主要スポットを効率よく巡る</li>
            <li>安心のサポート体制</li>
            <li>柔軟な出発日・日程調整</li>
            <li>季節限定の特別プランも多数</li>
        </ul>
    </div>
</section>

<!-- SECTION 3: CUSTOMER TESTIMONIALS (Optional Short) -->
<section class="package-testimonials">
    <div class="container">
        <h2>お客様の声</h2>
        <p>「東京ツアーは初めてでも安心して楽しめました。」 - 山田 太郎</p>
        <p>「京都・奈良の文化体験が最高でした。」 - 佐藤 花子</p>
    </div>
</section>

<!-- SECTION 4: CALL TO ACTION -->
<section class="package-cta">
    <div class="container">
        <h2>ご予約・お問い合わせはこちら</h2>
        <a href="contact.php" class="btn-primary">予約ページへ</a>
    </div>
</section>

<?php
include 'footer.php';
?>
