<?php

include ('Database_Mysql_Connect_I.php');
include ('stock_queries.php');
include ('stock_function.php');
include('transactions.php');






$db = new Mysql_Connect_I('localhost', 'stocks', 'root', '');
$myQuery = new stocks_query($db);
$stockfunc = new stock_function();
$myTransactions = new transactions($myQuery);


$current_stocksSold = $myQuery->listbyTickerPortSoldStocks();

foreach($current_stocksSold as $stock){
        $stockfunc->fifoSale($myQuery, $stock["Ticker"], $stock["port_id"]);
}
/*

$myTransactions->getTransactionsByYear(7,2026);
*/


