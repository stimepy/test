<?php




class stocks_query
{
    private $myDb;

    public function __construct($db)
    {
        $this->myDb = $db;
    }


    public function getBuys($ticker, $port_id)
    {
        return $this->salepurchase($ticker, $port_id, $buy = '1, 10, 21, 37,30'); // These represent 1:buy,10:stock split,21:transfer in, 37: spin off
    }

    public function getSells($ticker, $port_id)
    {
        return $this->salepurchase($ticker, $port_id, $sell = '2, 20'); //This Represents 2:sell, 20 transfer out
    }

    private function salepurchase($ticker, $port_id, $action)
    {
        return $this->myDb->CommandQuery("SELECT  Purc_sold_id,action_date, num_shares, price_per_share, Initial_fee, Total_add_fees, ACTIVE, shares_left, case when split_his IS NOT NULL then 'Split' END sp, split_his
                FROM stock_purc_sold 
                WHERE  act_id in( " . $action . " ) AND stock_id = (SELECT stock_id FROM stock_desc WHERE ticker = '" . $ticker . "') AND port_id = " . $port_id . " AND ACTIVE = 1
                ORDER BY action_date");
    }


    public function UpdateSharesleft($shareLeft, $ShareIds){
        $this->myDb->UpdateQuery(array('shares_left' => $shareLeft), "stock_purc_sold", "purc_sold_id = " . $ShareIds);
    }

    public function updateSaleActive($isActive,$idsToUpdate){
        $this->myDb->UpdateQuery(array('active' => $isActive), "stock_purc_sold", "purc_sold_id IN(".$idsToUpdate.")");
    }

    public function listbyTickerPortSoldStocks()
    {
        return $this->myDb->CommandQuery("select DISTINCT(ticker) as Ticker,port_id from stock_desc sd inner join stock_purc_sold using(stock_id) where act_id = 2 and ACTIVE = 1 GROUP BY Ticker, port_id ORDER BY ticker");
    }

    public function getTransactionByYear($port_id, $year){
        return $this->tranactions($port_id, $year);
    }

    public function getAlltranactions($port_id){
        $minYearQuery = "'(select EXTRACT(YEAR from min(date_of_transaction)) FROM tranactions WHERE port_id = ".$port_id.")'";
        return $this->tranactions($port_id, $minYearQuery);
    }
    private function tranactions($port_id, $year){

        return $this->myDb->CommandQuery("select date_of_transaction dateot,act_desc, t.act_id, cash, case when t.act_id = 8 then sd.ticker end tick, ticker, t.trans_id
	from tranactions t left join possible_actions pa using(act_id) left join div_record dr on(date_of_transaction = pay_date and t.trans_id = dr.trans_id and t.act_id = 8)
	left join stock_desc sd on(dr.stock_id = sd.stock_id)
	where t.port_id IN ( ".$port_id." ) and extract(YEAR from date_of_transaction) >= ".$year."
 UNION all
 SELECT concat(stock_year, '-01-01')  dateot, 'Start', 0, start_value, NULL, NULL, NULL
	FROM transaction_start_end
	where port_id IN ( ".$port_id." ) AND stock_year = ".$year."
	order by dateot, trans_id");
    }
	
	public function Sale_record($stock_purc_id, $stock_sale_id, $shares){
		$this->myDb->CommandQuery("insert into stock_sale_record(stock_purc_sold_buy_id, stock_purc_sold_sell_id, shares) values(". $stock_purc_id .", ". $stock_sale_id .", ". $shares .")",0);
	}

	public getSplitHistory($split_his){
		return $this->myDb->CommandQuery("SELECT action_date, multiplier_stock, multiplier_price FROM stock_split where ACTIVE = 1 AND split_his = ". $split_his .")");
	}
}
