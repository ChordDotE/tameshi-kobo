<?php
// 練習用に作った架空のお店「ためし菓子店」の問い合わせの送信処理(直した後)。
// PHP 7.4 でも PHP 8 でも同じに動く。変えたのは 2 か所だけ。

$fields = array('name' => 'お名前', 'email' => 'メール', 'body' => 'ご用件');
$items  = isset($_POST['items']) ? $_POST['items'] : null;   // 予約の品(選ばないと null)

$lines = array();
foreach ($fields as $key => $label) {                        // (1) each() を foreach に
    $lines[] = $label . ': ' . trim($_POST[$key] ?? '');
}

$lines[] = '予約の品の数: ' . count((array) $items);           // (2) null は 0 件として数える

mb_send_mail('shop@example.com', 'お問い合わせ', implode("\n", $lines));
header('Location: /contact/thanks/');
