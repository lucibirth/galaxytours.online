<?php
// terms.php - ギャラクシーツアー 利用規約
include 'header.php';
?>

<!-- HERO SECTION -->
<section class="terms-hero">
    <div class="container">
        <h1>利用規約</h1>
        <p>本利用規約（以下「本規約」）は、ギャラクシーツアー（以下「当社」）が提供する旅行サービスの利用条件を定めたものです。ご利用の前に必ずお読みください。</p>
    </div>
</section>

<!-- SECTION 1: Acceptance of Terms -->
<section class="terms-section">
    <div class="container">
        <h2>第1条：規約の適用</h2>
        <p>
            本規約は、当社が提供するすべての旅行サービス、ウェブサイトおよびオンライン予約システムに適用されます。
            お客様は本サービスを利用することにより、本規約に同意したものとみなされます。
        </p>
    </div>
</section>

<!-- SECTION 2: Booking Rules -->
<section class="terms-section">
    <div class="container">
        <h2>第2条：予約および支払い</h2>
        <p>
            旅行予約は当社ウェブサイトまたはお問い合わせフォームを通じて行われます。予約完了後、担当者から確認の連絡をいたします。
            支払いは銀行振込、クレジットカード決済、または当社指定の方法で行うものとし、支払い完了をもって予約確定となります。
        </p>
        <ul>
            <li>支払い期限を過ぎた場合、予約は自動的にキャンセルされることがあります。</li>
            <li>料金は旅行日程、宿泊施設、交通手段により変動する場合があります。</li>
        </ul>
    </div>
</section>

<!-- SECTION 3: Cancellation Policy -->
<section class="terms-section">
    <div class="container">
        <h2>第3条：キャンセルおよび変更</h2>
        <p>
            ご予約後のキャンセルや日程変更については、当社のキャンセル規定に従って対応いたします。
            キャンセル料は旅行開始日までの期間に応じて発生する場合があります。
        </p>
        <ul>
            <li>旅行開始日の7日前まで：料金の10％</li>
            <li>旅行開始日の3日前まで：料金の30％</li>
            <li>旅行開始日当日：料金の100％</li>
        </ul>
    </div>
</section>

<!-- SECTION 4: Travel Safety -->
<section class="terms-section">
    <div class="container">
        <h2>第4条：旅行中の安全と責任</h2>
        <p>
            当社は旅行サービス提供に最大限の注意を払いますが、天候、交通機関の遅延、天災等による損害については責任を負いかねます。
            お客様は旅行中の安全確保に注意し、案内に従って行動する義務があります。
        </p>
    </div>
</section>

<!-- SECTION 5: Intellectual Property -->
<section class="terms-section">
    <div class="container">
        <h2>第5条：知的財産権</h2>
        <p>
            本ウェブサイトに掲載されているテキスト、画像、動画、ロゴ、デザイン等の知的財産権は当社または正当な権利者に帰属します。
            お客様は、無断で複製、転載、改変することはできません。
        </p>
    </div>
</section>

<!-- SECTION 6: Privacy Compliance -->
<section class="terms-section">
    <div class="container">
        <h2>第6条：個人情報の取り扱い</h2>
        <p>
            お客様から収集した個人情報は、プライバシーポリシーに基づき適切に管理されます。無断で第三者に提供することはありません。
        </p>
    </div>
</section>

<!-- SECTION 7: Policy Updates -->
<section class="terms-section">
    <div class="container">
        <h2>第7条：規約の変更</h2>
        <p>
            当社は、法令の改正やサービス内容の変更に応じて、予告なく本規約を改定することがあります。
            変更後は本ページに掲載される内容が最新の規約となります。
        </p>
    </div>
</section>

<!-- INLINE CSS -->
<style>
.terms-hero {
    padding: 80px 0;
    background: url('banner.jpg') center/cover no-repeat;
    color: #fff;
    text-align: center;
}
.terms-hero h1 { font-size: 42px; margin-bottom: 12px;color: #000; }
.terms-hero p { font-size: 18px; max-width: 720px; margin: auto;color: #000; }

.terms-section {
    padding: 60px 0;
}
.terms-section .container { max-width: 900px; margin: auto; padding: 0 15px; }
.terms-section h2 {
    font-size: 28px;
    text-align: center;
    margin-bottom: 20px;
}
.terms-section p {
    font-size: 15px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 16px;
}
.terms-section ul {
    list-style: disc;
    padding-left: 20px;
    color: #555;
    font-size: 15px;
    line-height: 1.8;
}
.terms-section ul li { margin-bottom: 8px; }

@media(max-width:768px){
    .terms-hero h1 { font-size: 32px; color: #000;}
    .terms-hero p { font-size: 16px; color: #000;}
    .terms-section h2 { font-size: 24px;color: #000; }
    .terms-section p, .terms-section ul li { font-size: 14px; }
}
</style>

<?php
include 'footer.php';
?>
