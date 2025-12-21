<?php


namespace Google\Service\ShoppingContent;

class RepricingProductReport extends \Google\Collection
{
  protected $collection_key = 'ruleIds';
  
  public $applicationCount;
  
  public $buyboxWinningProductStats;
  protected $buyboxWinningProductStatsType = RepricingProductReportBuyboxWinningProductStats::class;
  protected $buyboxWinningProductStatsDataType = '';
  
  public $date;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $highWatermark;
  protected $highWatermarkType = PriceAmount::class;
  protected $highWatermarkDataType = '';
  
  public $inapplicabilityDetails;
  protected $inapplicabilityDetailsType = InapplicabilityDetails::class;
  protected $inapplicabilityDetailsDataType = 'array';
  
  public $lowWatermark;
  protected $lowWatermarkType = PriceAmount::class;
  protected $lowWatermarkDataType = '';
  
  public $orderItemCount;
  
  public $ruleIds;
  
  public $totalGmv;
  protected $totalGmvType = PriceAmount::class;
  protected $totalGmvDataType = '';
  
  public $type;

  
  public function setApplicationCount($applicationCount)
  {
    $this->applicationCount = $applicationCount;
  }
  
  public function getApplicationCount()
  {
    return $this->applicationCount;
  }
  
  public function setBuyboxWinningProductStats(RepricingProductReportBuyboxWinningProductStats $buyboxWinningProductStats)
  {
    $this->buyboxWinningProductStats = $buyboxWinningProductStats;
  }
  
  public function getBuyboxWinningProductStats()
  {
    return $this->buyboxWinningProductStats;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setHighWatermark(PriceAmount $highWatermark)
  {
    $this->highWatermark = $highWatermark;
  }
  
  public function getHighWatermark()
  {
    return $this->highWatermark;
  }
  
  public function setInapplicabilityDetails($inapplicabilityDetails)
  {
    $this->inapplicabilityDetails = $inapplicabilityDetails;
  }
  
  public function getInapplicabilityDetails()
  {
    return $this->inapplicabilityDetails;
  }
  
  public function setLowWatermark(PriceAmount $lowWatermark)
  {
    $this->lowWatermark = $lowWatermark;
  }
  
  public function getLowWatermark()
  {
    return $this->lowWatermark;
  }
  
  public function setOrderItemCount($orderItemCount)
  {
    $this->orderItemCount = $orderItemCount;
  }
  
  public function getOrderItemCount()
  {
    return $this->orderItemCount;
  }
  
  public function setRuleIds($ruleIds)
  {
    $this->ruleIds = $ruleIds;
  }
  
  public function getRuleIds()
  {
    return $this->ruleIds;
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


class_alias(RepricingProductReport::class, 'Google_Service_ShoppingContent_RepricingProductReport');
