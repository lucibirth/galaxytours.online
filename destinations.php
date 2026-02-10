<?php
// destinations.php - ギャラクシーツアー 人気観光地ページ
include 'header.php';
?>

<!-- HERO SECTION FOR DESTINATIONS PAGE -->
<section class="destinations-hero">
    <div class="container">
        <h1>人気観光地（日本）</h1>
        <p>日本国内で人気の観光スポットやおすすめの旅行先をご紹介します。</p>
    </div>
</section>

<!-- SECTION 1: DESTINATION GRID -->
<section class="destinations-list">
    <div class="container">
        <h2>おすすめ観光地</h2>
        <div class="destinations-grid">

            <!-- Destination 1 -->
            <div class="destination-card">
                <img src="d1.jpg" alt="東京">
                <div class="destination-info">
                    <h3>東京</h3>
                    <p>近代都市と伝統文化が融合する、日本を代表する大都市です。</p>
                </div>
            </div>

            <!-- Destination 2 -->
            <div class="destination-card">
                <img src="d2.jpg" alt="京都">
                <div class="destination-info">
                    <h3>京都</h3>
                    <p>歴史ある寺院や町並みが残り、日本文化を深く体験できます。</p>
                </div>
            </div>

            <!-- Destination 3 -->
            <div class="destination-card">
                <img src="d3.jpg" alt="大阪">
                <div class="destination-info">
                    <h3>大阪</h3>
                    <p>活気ある街並みと豊かな食文化で親しまれる都市です。</p>
                </div>
            </div>

            <!-- Destination 4 -->
            <div class="destination-card">
                <img src="d4.jpg" alt="北海道">
                <div class="destination-info">
                    <h3>北海道</h3>
                    <p>四季折々の自然と広大な景色を楽しめる国内屈指のリゾートエリアです。</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECTION 2: WHY VISIT JAPAN -->
<section class="destination-benefits">
    <div class="container">
        <h2>日本を訪れる理由</h2>
        <ul>
            <li>伝統文化と現代都市の融合を体験</li>
            <li>四季折々の美しい自然景観</li>
            <li>美味しい食文化を楽しめる</li>
            <li>安全で安心な旅行環境</li>
        </ul>
    </div>
</section>

<!-- SECTION 3: CALL TO ACTION -->
<section class="destination-cta">
    <div class="container">
        <h2>旅行プランのご予約はこちら</h2>
        <a href="contact.php" class="btn-primary">予約ページへ</a>
    </div>
</section>

<?php
include 'footer.php';
?>
