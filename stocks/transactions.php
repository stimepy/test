<?php

include('./Template/tranaction.php');

class transactions
{

    private $myQuery;

    /**
     * Basic Constructor
     * @param $dbQuery
     */
    public function __construct($dbQuery)
    {
        $this->myQuery = $dbQuery;
    }


    public function getTransactionsByYear($port_id, $year){
        $transactions = $this->runningTotal($this->myQuery->getTransactionByYear($port_id, $year));
        displayTran($transactions);
    }

    public function getTransactionsAll($port_id){
        $transactions = $this->runningTotal($this->myQuery->getAlltranactions($port_id));
        displayTran($transactions);
    }

    /**
     * Makes a running total.
     * @param $transactions
     * @return array
     */
    private function runningTotal($transactions){
        $total= 0;
        for($i = 0; $i < count($transactions); $i++){
             $total = $transactions[$i]['cash'] + $total;
            $transactions[$i]['dividend'] = '';
             if(($transactions[$i]['act_id'] == 8)){
                 $transactions[$i]['dividend'] = $transactions[$i]['cash'];
                 $transactions[$i]['cash'] = '';
             }
            $transactions[$i]['Running_Totals'] = round($total,2);
        }
        return $transactions;
    }



}//class