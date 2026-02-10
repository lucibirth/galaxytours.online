<?php
// booking.php - ギャラクシーツアー 予約・お問い合わせページ
include 'header.php';

$success_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);

    // Normally save to DB or send email
    $success_message = 'フォームが送信されました。後ほど担当者よりご連絡いたします。';
}
?>

<!-- HERO SECTION -->
<section class="booking-hero">
    <div class="container">
        <h1>旅行予約・お問い合わせ</h1>
        <p>以下のフォームに必要事項をご入力ください。担当者より折り返しご連絡いたします。</p>
    </div>
</section>

<!-- SECTION 1: BOOKING FORM -->
<section class="booking-form-section">
    <div class="container">
        <h2>予約フォーム</h2>

        <?php if ($success_message): ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <form id="bookingForm" method="POST" action="">
            <div class="form-group">
                <label for="name">お名前</label>
                <input type="text" name="name" id="name" placeholder="例：山田 太郎" required>
            </div>

            <div class="form-group">
                <label for="email">メールアドレス</label>
                <input type="email" name="email" id="email" placeholder="例：example@email.com" required>
            </div>

            <div class="form-group">
                <label for="phone">電話番号</label>
                <input type="tel" name="phone" id="phone" placeholder="例：03-1234-5678" required>
            </div>

            <div class="form-group">
                <label for="message">ご希望内容 / コメント</label>
                <textarea name="message" id="message" rows="5" placeholder="例：京都ツアー希望" required></textarea>
            </div>

            <button type="submit" class="btn-primary">送信</button>
        </form>
    </div>
</section>

<script>
// Auto-hide success message and reset form after 5s
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById('bookingForm');
    const successDiv = document.querySelector('.success-message');

    if(successDiv){
        setTimeout(() => {
            successDiv.style.display = 'none';
            form.reset();
        }, 5000);
    }
});
</script>

<!-- SECTION 2: HOW IT WORKS / 予約方法 -->
<section class="booking-instructions">
    <div class="container">
        <h2>予約方法</h2>
        <ul>
            <li>ステップ1: 予約フォームに必要事項を入力</li>
            <li>ステップ2: 担当者から確認メールまたは電話を受け取る</li>
            <li>ステップ3: ご希望の旅行日程と料金を確定</li>
            <li>ステップ4: 支払い完了後、予約完了通知を受け取る</li>
        </ul>
    </div>
</section>

<!-- SECTION 3: TRAVEL TIPS / 旅行のヒント -->
<section class="travel-tips">
    <div class="container">
        <h2>旅行のヒント</h2>
        <p>初めての旅行でも安心して楽しむために、事前に交通手段や観光地の情報をチェックしておきましょう。</p>
        <ul>
            <li>必要に応じて、旅行保険に加入する</li>
            <li>季節ごとの服装や持ち物を確認</li>
            <li>宿泊先や観光地の予約確認を事前に行う</li>
            <li>連絡先をメモして万一に備える</li>
        </ul>
    </div>
</section>

<?php
include 'footer.php';
?>
