<?php



$tot_shares = 0;
$i=0;
$myShares = 0;
$tot = 0;
foreach( $purchases as $purch ) {
    if ($i > 0) {
        $myShares = $purch['num_shares'];
    }
    elseif(!empty($purch['shares_left'])){
        $myShares = $purch['shares_left'];
    }
    $tot = ($purch['price_per_share'] * $myShares) + $tot;

    $tot_shares= $purch['num_shares']+$tot_shares;
    $i++;
}
echo $tot ." || ".  $tot_shares ."|| <html></html><br/> ";
echo $tot/$tot_shares;  // 230.86
// update
