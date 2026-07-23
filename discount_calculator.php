<?php
$original_amount = 5000;
$discount_rate = 0.2;
$discount_amount = $original_amount * $discount_rate;
$final_price = $original_amount - $discount_amount;

echo "$final_price <br>";


$number = 28753972;
if ($number % 2 == 0) {
    echo "{$number}は偶数です <br>";
} else {
    echo "{$number}は奇数です <br>";
}


$age = 19;
$membership = true;
$student = true;


if ($age >= 18 && $membership) {
    echo '割引が適用されます<br>';
}
;
if ($age >= 65 || $student) {
    echo 'シニア・学生割引が適用される<br>';
}
;


$score = 100;
echo "初期スコア: {$score} 点<br>";

$score += 50;
echo "ボーナスステージクリア{$score}点<br>";

$score -= 30;
echo "ダメージを受ける{$score}点<br>";

$score *= 2;
echo "最終スコア{$score}点<br>";

