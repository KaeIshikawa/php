<?php
$name =htmlspecialchars($_POST['name'], ENT_QUOTES);
$choices =htmlspecialchars($_POST['choices'],ENT_QUOTES);
$number =htmlspecialchars($_POST['number'], ENT_QUOTES);

echo "私の名前は、". $name . "<br/>";
echo "希望の商品は、". $choices . "<br/>";
echo "注文数は、". $number . "<br/>";

