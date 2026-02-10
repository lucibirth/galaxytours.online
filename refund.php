<?php
// refund-policy.php - ギャラクシーツアー 返金・キャンセルポリシー
include 'header.php';
?>

<!-- HERO SECTION -->
<section class="refund-hero">
    <div class="container">
        <h1>返金・キャンセルポリシー</h1>
        <p>ギャラクシーツアーでは、お客様の予約キャンセルや返金に関して明確で公正なルールを定めています。本ポリシーをご確認の上、安心してご予約ください。</p>
    </div>
</section>

<!-- SECTION 1: Introduction -->
<section class="refund-section">
    <div class="container">
        <h2>はじめに</h2>
        <p>
            当社では、お客様に安心して旅行サービスをご利用いただくため、キャンセルおよび返金の手続きを明確に定めています。
            ご予約前に必ず本ポリシーをご確認ください。ご予約後にキャンセルを希望される場合、以下の規定が適用されます。
        </p>
    </div>
</section>

<!-- SECTION 2: Cancellation Rules -->
<section class="refund-section">
    <div class="container">
        <h2>キャンセル規定</h2>
        <p>
            ご予約後のキャンセルは、旅行開始日までの期間に応じて以下のキャンセル料が発生します。
        </p>
        <ul>
            <li>旅行開始日の7日前まで：旅行料金の10%</li>
            <li>旅行開始日の3日前まで：旅行料金の30%</li>
            <li>旅行開始日当日：旅行料金の100%</li>
        </ul>
        <p>
            キャンセル手続きは、当社ウェブサイトのお問い合わせフォームまたは電話で行うことができます。
            手続き完了後、確認メールを送付いたします。
        </p>
    </div>
</section>

<!-- SECTION 3: Refund Process -->
<section class="refund-section">
    <div class="container">
        <h2>返金手続き</h2>
        <p>
            キャンセル料を差し引いた残金の返金は、支払い方法に応じて返金いたします。
            クレジットカードでの支払いの場合はカード会社を通じて返金されます。銀行振込の場合は指定口座へ返金いたします。
        </p>
        <p>
            返金処理には通常7〜10営業日程度かかる場合があります。予めご了承ください。
        </p>
    </div>
</section>

<!-- SECTION 4: Non-Refundable Situations -->
<section class="refund-section">
    <div class="container">
        <h2>返金不可の場合</h2>
        <p>
            以下の場合、返金はできませんのでご注意ください。
        </p>
        <ul>
            <li>旅行開始日当日のキャンセル</li>
            <li>天災、自然災害、交通機関の遅延など、当社の責に帰さない理由によるキャンセル</li>
            <li>無断で旅行に参加されなかった場合</li>
        </ul>
    </div>
</section>

<!-- SECTION 5: Changes by Company -->
<section class="refund-section">
    <div class="container">
        <h2>当社による旅行内容変更の場合</h2>
        <p>
            天候や交通事情、宿泊施設の都合により、旅行内容を変更する場合があります。
            その際は、代替案の提供または返金対応を行います。
            お客様には事前に通知し、柔軟に対応いたします。
        </p>
    </div>
</section>

<!-- SECTION 6: Contact for Refund -->
<section class="refund-section">
    <div class="container">
        <h2>お問い合わせ先</h2>
        <p>
            返金やキャンセルについてご不明な点がある場合は、下記までご連絡ください。
        </p>
        <p>
            <strong>ギャラクシーツアー</strong><br>
            所在地：第2林ビル 20, Dai 2 Hayashi, Building 1F/2F, １丁目-８-２０ 北品川 品川区 東京都 140-0001<br>
            電話番号：03-6822-8779<br>
            メール：info@galaxytour.jp
        </p>
    </div>
</section>

<!-- INLINE CSS -->
<style>
.refund-hero {
    padding: 80px 0;
    background: url('banner.jpg') center/cover no-repeat;
    color: #fff;
    text-align: center;
}
.refund-hero h1 { font-size: 42px; margin-bottom: 12px;color: #000; }
.refund-hero p { font-size: 18px; max-width: 720px; margin: auto;color: #000; }

.refund-section {
    padding: 60px 0;
}
.refund-section .container { max-width: 900px; margin: auto; padding: 0 15px; }
.refund-section h2 {
    font-size: 28px;
    text-align: center;
    margin-bottom: 20px;
}
.refund-section p {
    font-size: 15px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 16px;
}
.refund-section ul {
    list-style: disc;
    padding-left: 20px;
    color: #555;
    font-size: 15px;
    line-height: 1.8;
}
.refund-section ul li { margin-bottom: 8px; }

@media(max-width:768px){
    .refund-hero h1 { font-size: 32px;color: #000; }
    .refund-hero p { font-size: 16px;color: #000; }
    .refund-section h2 { font-size: 24px; color: #000;}
    .refund-section p, .refund-section ul li { font-size: 14px; }
}
</style>

<?php
include 'footer.php';
?>
