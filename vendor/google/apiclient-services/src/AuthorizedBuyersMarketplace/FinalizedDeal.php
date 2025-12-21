<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class FinalizedDeal extends \Google\Model
{
  
  public const DEAL_SERVING_STATUS_DEAL_SERVING_STATUS_UNSPECIFIED = 'DEAL_SERVING_STATUS_UNSPECIFIED';
  
  public const DEAL_SERVING_STATUS_ACTIVE = 'ACTIVE';
  
  public const DEAL_SERVING_STATUS_ENDED = 'ENDED';
  
  public const DEAL_SERVING_STATUS_PAUSED_BY_BUYER = 'PAUSED_BY_BUYER';
  
  public const DEAL_SERVING_STATUS_PAUSED_BY_SELLER = 'PAUSED_BY_SELLER';
  protected $dealType = Deal::class;
  protected $dealDataType = '';
  protected $dealPausingInfoType = DealPausingInfo::class;
  protected $dealPausingInfoDataType = '';
  
  public $dealServingStatus;
  
  public $name;
  
  public $readyToServe;
  protected $rtbMetricsType = RtbMetrics::class;
  protected $rtbMetricsDataType = '';

  
  public function setDeal(Deal $deal)
  {
    $this->deal = $deal;
  }
  
  public function getDeal()
  {
    return $this->deal;
  }
  
  public function setDealPausingInfo(DealPausingInfo $dealPausingInfo)
  {
    $this->dealPausingInfo = $dealPausingInfo;
  }
  
  public function getDealPausingInfo()
  {
    return $this->dealPausingInfo;
  }
  
  public function setDealServingStatus($dealServingStatus)
  {
    $this->dealServingStatus = $dealServingStatus;
  }
  
  public function getDealServingStatus()
  {
    return $this->dealServingStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReadyToServe($readyToServe)
  {
    $this->readyToServe = $readyToServe;
  }
  
  public function getReadyToServe()
  {
    return $this->readyToServe;
  }
  
  public function setRtbMetrics(RtbMetrics $rtbMetrics)
  {
    $this->rtbMetrics = $rtbMetrics;
  }
  
  public function getRtbMetrics()
  {
    return $this->rtbMetrics;
  }
}


class_alias(FinalizedDeal::class, 'Google_Service_AuthorizedBuyersMarketplace_FinalizedDeal');
