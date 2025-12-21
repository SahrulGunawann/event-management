<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleReportBuyboxWinningRuleStats extends \Google\Model
{
  
  public $buyboxWonProductCount;

  
  public function setBuyboxWonProductCount($buyboxWonProductCount)
  {
    $this->buyboxWonProductCount = $buyboxWonProductCount;
  }
  
  public function getBuyboxWonProductCount()
  {
    return $this->buyboxWonProductCount;
  }
}


class_alias(RepricingRuleReportBuyboxWinningRuleStats::class, 'Google_Service_ShoppingContent_RepricingRuleReportBuyboxWinningRuleStats');
