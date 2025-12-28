<?php


namespace Google\Service\ShoppingContent;

class RepricingProductReportBuyboxWinningProductStats extends \Google\Model
{
  
  public $buyboxWinsCount;

  
  public function setBuyboxWinsCount($buyboxWinsCount)
  {
    $this->buyboxWinsCount = $buyboxWinsCount;
  }
  
  public function getBuyboxWinsCount()
  {
    return $this->buyboxWinsCount;
  }
}


class_alias(RepricingProductReportBuyboxWinningProductStats::class, 'Google_Service_ShoppingContent_RepricingProductReportBuyboxWinningProductStats');
