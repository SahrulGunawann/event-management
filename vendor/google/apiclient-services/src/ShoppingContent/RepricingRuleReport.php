<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleReport extends \Google\Collection
{
  protected $collection_key = 'inapplicableProducts';
  
  public $buyboxWinningRuleStats;
  protected $buyboxWinningRuleStatsType = RepricingRuleReportBuyboxWinningRuleStats::class;
  protected $buyboxWinningRuleStatsDataType = '';
  
  public $date;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $impactedProducts;
  
  public $inapplicabilityDetails;
  protected $inapplicabilityDetailsType = InapplicabilityDetails::class;
  protected $inapplicabilityDetailsDataType = 'array';
  
  public $inapplicableProducts;
  
  public $orderItemCount;
  
  public $ruleId;
  
  public $totalGmv;
  protected $totalGmvType = PriceAmount::class;
  protected $totalGmvDataType = '';
  
  public $type;

  
  public function setBuyboxWinningRuleStats(RepricingRuleReportBuyboxWinningRuleStats $buyboxWinningRuleStats)
  {
    $this->buyboxWinningRuleStats = $buyboxWinningRuleStats;
  }
  
  public function getBuyboxWinningRuleStats()
  {
    return $this->buyboxWinningRuleStats;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setImpactedProducts($impactedProducts)
  {
    $this->impactedProducts = $impactedProducts;
  }
  
  public function getImpactedProducts()
  {
    return $this->impactedProducts;
  }
  
  public function setInapplicabilityDetails($inapplicabilityDetails)
  {
    $this->inapplicabilityDetails = $inapplicabilityDetails;
  }
  
  public function getInapplicabilityDetails()
  {
    return $this->inapplicabilityDetails;
  }
  
  public function setInapplicableProducts($inapplicableProducts)
  {
    $this->inapplicableProducts = $inapplicableProducts;
  }
  
  public function getInapplicableProducts()
  {
    return $this->inapplicableProducts;
  }
  
  public function setOrderItemCount($orderItemCount)
  {
    $this->orderItemCount = $orderItemCount;
  }
  
  public function getOrderItemCount()
  {
    return $this->orderItemCount;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setTotalGmv(PriceAmount $totalGmv)
  {
    $this->totalGmv = $totalGmv;
  }
  
  public function getTotalGmv()
  {
    return $this->totalGmv;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RepricingRuleReport::class, 'Google_Service_ShoppingContent_RepricingRuleReport');
