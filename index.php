<?php

require_once('class/LotteryHistoric.php');
require_once('class/Lottery.php');

define("PURCHASED_TICKETS", 20);
$lottery = new Lottery();
//$lotteryHistory = new LotteryHistoric();
//var_dump($lotteryHistory);

for($i = 0; $i < PURCHASED_TICKETS; ++$i) {
    $lottery->buyNumber();
}

var_dump($lottery);

