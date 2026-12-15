<?php
// 練習用に作った架空のお店「ためし菓子店」の問い合わせの送信処理(直す前)。
// PHP 7.4 までは動くが、PHP 8 に上げると 2 か所で止まり、フォームが送れなくなる。

$fields = array('name' => 'お名前', 'email' => 'メール', 'body' => 'ご用件');
$items  = isset($_POST['items']) ? $_POST['items'] : null;   // 予約の品(選ばないと null)

$lines = array();
reset($fields);
while (list($key, $label) = each($fields)) {                 // (1) each() は PHP 8 で削除
    $lines[] = $label . ': ' . trim($_POST[$key]);
}

$lines[] = '予約の品の数: ' . count($items);                   // (2) PHP 8 では null を数えると止まる

mb_send_mail('shop@example.com', 'お問い合わせ', implode("\n", $lines));
header('Location: /contact/thanks/');
