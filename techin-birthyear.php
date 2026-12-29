<?php
$birthYear = 2007; // birth year (A.D.)
$birthMonth = 4; // birth month (April)

$age = date("Y") - $birthYear - (date("n") < $birthMonth ? 1 : 0);
echo "Age: $age years old<br>";

if ($age >= 20) {
 echo "You are legally an adult<br>";
} else {
 echo "You are not legally an adult yet<br>";
}

$animals = ["ชวด", "ฉลู", "ขาล", "เถาะ", "มะโรง", "มะเส็ง",
 "มะเมีย", "มะแม", "วอก", "ระกา", "จอ", "กุน"];

echo "Chinese zodiac: ปี" . $animals[($birthYear - 4) % 12];
?>