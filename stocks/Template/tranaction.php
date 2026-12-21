<?php

function displayTran($transactions)
{
    echo "
<html>
    <link rel=\"stylesheet\" href=\"./Template/CSS/trans.css\" type=\"text/css\" />
    <div class=\"divTable\" style=\"width: 60%;\" >
        <div class=\"divTableBody\">
            <div class=\"divTableRow\">
                <div class=\"divTableCell\">Date of Transaction</div>
                <div class=\"divTableCell\">Action</div>
                <div class=\"divTableCell\">Dividend</div>
                <div class=\"divTableCell\">Cash Amount</div>
                <div class=\"divTableCell\">Dividend Ticker</div>
                <div class=\"divTableCell\">Running Total</div>
            </div>";
    foreach ($transactions as $transaction) {
        echo "        <div class=\"divTableRow\">
                <div class=\"divTableCell\">" . $transaction['dateot'] . "</div>
                <div class=\"divTableCell\">" . $transaction['act_desc'] . "</div>
                <div class=\"divTableCell\">" . $transaction['cash'] . "</div>
                <div class=\"divTableCell\">" . $transaction['dividend'] . "</div>
                <div class=\"divTableCell\">" . $transaction['ticker'] . "</div>
                <div class=\"divTableCell\">" . $transaction['Running_Totals'] . "</div>
            </div>";
    }
    echo "    </div>
    </div>
</html>";
}