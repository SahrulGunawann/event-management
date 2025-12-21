<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleStatsBasedRule extends \Google\Model
{
  
  public $percentageDelta;
  
  public $priceDelta;

  
  public function setPercentageDelta($percentageDelta)
  {
    $this->percentageDelta = $percentageDelta;
  }
  
  public function getPercentageDelta()
  {
    return $this->percentageDelta;
  }
  
  public function setPriceDelta($priceDelta)
  {
    $this->priceDelta = $priceDelta;
  }
  
  public function getPriceDelta()
  {
    return $this->priceDelta;
  }
}


class_alias(RepricingRuleStatsBasedRule::class, 'Google_Service_ShoppingContent_RepricingRuleStatsBasedRule');
