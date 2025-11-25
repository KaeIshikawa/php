<?php
$people = array('Taro', 'Jiro', 'Saburo');
var_dump($people);
echo $people[0];
echo '<br/>';
$people =array('Ichiro' , 'Hanako' , 'Kyoko');
    foreach($people as $person){
        echo $person;
        echo '<br/>';
    }
$people =[
    'person1'=> 'Kae',
    'person2'=> 'Hina',
    'person3'=> 'Fuyu',
];
foreach($people as $person => $name){
    echo $person ."は". $name . "です" . '</br>';
}
$people =[
    ['eric',25, 'men'],
    ['alex',20, 'men'],
    ['katy',16, 'women']
];
var_dump($people);
echo '</br>';
foreach($people as $person){
    echo $person[0] . '(' . $person[1].'歳' . $person[2] . ')'. '</br>';
}
