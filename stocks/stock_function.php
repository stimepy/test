<?php

class stock_function{

    public function __construct()
    {

    }

    public function fifoSale($myQuery, $stockId, $portId){

        $purchases = $myQuery->getBuys($stockId,$portId);
        $sold = $myQuery->getSells($stockId,$portId);
        // If no sales are present (active) then return.
        If($sold == -1){
            echo 'Nothing New';
            return false;
        }

        $purch_id = array();
        $sold_id = array();
        $shareleftid = $current_purchase = $sharescurpurch = $sharesLeft = 0;
		$soldshares = 0;
        echo "Starting: ". $stockId ." :: ". $portId ." : ";

        //based on FIFO
        foreach ($sold as $sale) {
            $saleShares = $sale['num_shares'];

            for ($i = $current_purchase; $i < count($purchases); $i++) {  // for2
                $value = $purchases[$i]['num_shares'];
                if ($i == 0 && !empty($purchases[$i]['shares_left'])) {
                    $value = $purchases[$i]['shares_left'];
                    $shareleftid = $purchases[$i]['Purc_sold_id'];
                }
                if ($i == $current_purchase && $sharesLeft > 0) {
                    $value = $sharesLeft;
                }
                elseif( $sharescurpurch > 0){
                    $saleShares = $sharescurpurch;
                }
                $tot = round($saleShares,6) - round($value,6);
				
				// Create sales record for profit/loss calculations.
				CreateSaleRecord($purchases[$i]['Purc_sold_id'], $sale['Purc_sold_id'], $value, $tot);
				
				// echo $tot ."=". (double)$saleShares ."-". (double)$value ." : ";
                // shares are still there from sale, the purchase left overs are 0, need new purchase.
                if ($tot > 0) {
                    $purchases[$i]['Active'] = 0;
                    array_push($purch_id, $purchases[$i]['Purc_sold_id']);
                    $sharescurpurch = $tot;
                //    echo " left1: $sharescurpurch : ID: ".$purchases[$i]['Purc_sold_id'] ."+". $sale['Purc_sold_id'];
				
                    //go to next purchase
                } //shares left over in purchase, need new SALE, keep on same purchase.
                elseif ($tot < 0) {
                    array_push($sold_id, $sale['Purc_sold_id']);
                    $purchases[$i]['sharesleft'] = $sharesLeft = $purchases[$i]['num_shares'] - ($purchases[$i]['num_shares'] + $tot);
                    $current_purchase = $i;
                    $sharescurpurch = 0;
					CreateSaleRecord($purchases[$i]['Purc_sold_id'], $sale['Purc_sold_id'], $value);
                //    echo " left2: ".$sharesLeft." : ID: ".$purchases[$i]['Purc_sold_id'] ."+". $sale['Purc_sold_id'];
                    break; // Go to next sale stay on current purchase
                } //It ALL zeroed out
                else {
                    $purchases[$i]['Active'] = 0;
                    array_push($purch_id, $purchases[$i]['Purc_sold_id']);
                    array_push($sold_id, $sale['Purc_sold_id']);
                    $current_purchase = $i + 1;
                    $sharesLeft = 0;
                    $sharescurpurch = 0;
                 //   echo " left3: 0 : ID: ".$purchases[$i]['Purc_sold_id'] ."+". $sale['Purc_sold_id'];
                    break; // Go to next sale and purchase
                }
            //    echo " <html></html><br/> ";
			
			} //for2 end

        //    echo " <html></html><br/> ";

        }

        if ($shareleftid > 0) {
            $myQuery->UpdateSharesleft('NULL', $shareleftid);
        }
        if($sharesLeft > 0) {
            $myQuery->UpdateSharesleft($sharesLeft, $purchases[$current_purchase]['Purc_sold_id']);
        }
        $salesToUpdate = implode(',', array_merge($purch_id, $sold_id));
        if(!empty($salesToUpdate) && strlen($salesToUpdate) > 0) {
            $myQuery->updateSaleActive($inactivate = 0, $salesToUpdate);
        }
        echo 'Complete: '.$stockId;
        echo " <html></html><br/> ";
        return true;
    } //fifoSale

	private function CreateSaleRecord($purc_id, $sale_id, $value, $sharesLeft){
		// Shares are negative or 0
		if($sharesLeft=<0){  
			$soldshares = $value;
		}
		/** Shares are positive so only a portion of the shares are gone. **/
		else($sharesLeft>0){
			$soldshares = $value - $sharesLeft;
		}
		$myQuery->Sale_record($purch_id, $sold_id, $soldshares);
	}

}// class