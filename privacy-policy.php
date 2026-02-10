<?php
// privacy-policy.php - ギャラクシーツアー プライバシーポリシー
include 'header.php';
?>

<!-- PRIVACY POLICY HERO -->
<section class="privacy-hero">
    <div class="container">
        <h1>プライバシーポリシー</h1>
        <p>ギャラクシーツアーは、お客様の個人情報を適切に保護することを重要視しています。本ポリシーでは、個人情報の収集、利用、管理方法についてご説明いたします。</p>
    </div>
</section>

<!-- SECTION 1: Introduction -->
<section class="privacy-section">
    <div class="container">
        <h2>はじめに</h2>
        <p>
            ギャラクシーツアー（以下「当社」）は、日本国内の旅行サービスを提供する企業として、
            お客様の個人情報の重要性を深く認識しております。当社は、個人情報の適切な保護と安全管理を行い、
            お客様に安心してサービスをご利用いただけるよう努めます。
        </p>
    </div>
</section>

<!-- SECTION 2: Collection of Information -->
<section class="privacy-section">
    <div class="container">
        <h2>個人情報の収集について</h2>
        <p>当社は、旅行予約やお問い合わせの際に、以下の情報を収集する場合があります。</p>
        <ul>
            <li>お名前、メールアドレス、電話番号</li>
            <li>ご住所（必要に応じて）</li>
            <li>旅行希望内容やコメントなどのご入力情報</li>
            <li>ウェブサイトのアクセス情報（IPアドレス、ブラウザ情報、訪問ページなど）</li>
        </ul>
        <p>収集する情報は、お客様へのサービス提供に必要な範囲で行われ、目的外での利用は行いません。</p>
    </div>
</section>

<!-- SECTION 3: Use of Information -->
<section class="privacy-section">
    <div class="container">
        <h2>個人情報の利用目的</h2>
        <p>当社は、収集した個人情報を以下の目的で利用いたします。</p>
        <ul>
            <li>旅行サービスの提供、予約の確認や管理</li>
            <li>お客様からのお問い合わせへの対応</li>
            <li>サービス改善や新サービスのご案内（ご希望の場合のみ）</li>
            <li>法令に基づく対応や安全管理のための利用</li>
        </ul>
        <p>お客様の同意なしに、上記以外の目的で個人情報を利用することはありません。</p>
    </div>
</section>

<!-- SECTION 4: Sharing Information -->
<section class="privacy-section">
    <div class="container">
        <h2>個人情報の第三者提供について</h2>
        <p>当社は、以下の場合を除き、個人情報を第三者に提供することはありません。</p>
        <ul>
            <li>お客様の同意がある場合</li>
            <li>法令に基づく場合</li>
            <li>旅行サービス提供に必要な範囲での協力会社への提供（例：宿泊施設、交通機関）</li>
        </ul>
    </div>
</section>

<!-- SECTION 5: Information Security -->
<section class="privacy-section">
    <div class="container">
        <h2>個人情報の安全管理</h2>
        <p>
            当社は、個人情報の漏えい、紛失、改ざんを防ぐため、技術的・物理的・組織的な安全対策を実施しています。
            社内規程に基づき、アクセス権限の制限や定期的な教育・監査を行い、情報管理の徹底を図っています。
        </p>
    </div>
</section>

<!-- SECTION 6: User Rights -->
<section class="privacy-section">
    <div class="container">
        <h2>お客様の権利</h2>
        <p>
            お客様は、当社に対してご自身の個人情報の開示、訂正、削除、利用停止を請求する権利があります。
            ご希望の場合は、下記のお問い合わせ先までご連絡ください。
        </p>
        <p>
            <strong>お問い合わせ先：</strong> ギャラクシーツアー<br>
            所在地：第2林ビル 20, Dai 2 Hayashi, Building 1F/2F, １丁目-８-２０ 北品川 品川区 東京都 140-0001<br>
            電話番号：03-6822-8779
        </p>
    </div>
</section>

<!-- SECTION 7: Policy Updates -->
<section class="privacy-section">
    <div class="container">
        <h2>プライバシーポリシーの変更について</h2>
        <p>
            本ポリシーは、法令の改正やサービス内容の変更に伴い、予告なく更新される場合があります。
            更新後は、本ページに最新の内容を掲載いたしますので、定期的にご確認ください。
        </p>
    </div>
</section>

<!-- INLINE CSS -->
<style>
.privacy-hero {
    padding: 80px 0;
    background: url('banner.jpg') center/cover no-repeat;
    color: #fff;
    text-align: center;
}
.privacy-hero h1 { font-size: 42px; margin-bottom: 12px;color: #000; }
.privacy-hero p { font-size: 18px; max-width: 720px; margin: auto;color: #000; }

.privacy-section {
    padding: 60px 0;
}
.privacy-section .container { max-width: 900px; margin: auto; padding: 0 15px; }
.privacy-section h2 {
    font-size: 28px;
    text-align: center;
    margin-bottom: 20px;
}
.privacy-section p {
    font-size: 15px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 16px;
}
.privacy-section ul {
    list-style: disc;
    padding-left: 20px;
    color: #555;
    font-size: 15px;
    line-height: 1.8;
}
.privacy-section ul li { margin-bottom: 8px; }

@media(max-width:768px){
    .privacy-hero h1 { font-size: 32px;color: #000; }
    .privacy-hero p { font-size: 16px;color: #000; }
    .privacy-section h2 { font-size: 24px; color: #000;}
    .privacy-section p, .privacy-section ul li { font-size: 14px; color: #000;}
}
</style>

<?php
include 'footer.php';
?>
