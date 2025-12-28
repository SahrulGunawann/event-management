<?php


namespace Google\Service\DisplayVideo;

class BiddingStrategy extends \Google\Model
{
  protected $fixedBidType = FixedBidStrategy::class;
  protected $fixedBidDataType = '';
  protected $maximizeSpendAutoBidType = MaximizeSpendBidStrategy::class;
  protected $maximizeSpendAutoBidDataType = '';
  protected $performanceGoalAutoBidType = PerformanceGoalBidStrategy::class;
  protected $performanceGoalAutoBidDataType = '';
  protected $youtubeAndPartnersBidType = YoutubeAndPartnersBiddingStrategy::class;
  protected $youtubeAndPartnersBidDataType = '';

  
  public function setFixedBid(FixedBidStrategy $fixedBid)
  {
    $this->fixedBid = $fixedBid;
  }
  
  public function getFixedBid()
  {
    return $this->fixedBid;
  }
  
  public function setMaximizeSpendAutoBid(MaximizeSpendBidStrategy $maximizeSpendAutoBid)
  {
    $this->maximizeSpendAutoBid = $maximizeSpendAutoBid;
  }
  
  public function getMaximizeSpendAutoBid()
  {
    return $this->maximizeSpendAutoBid;
  }
  
  public function setPerformanceGoalAutoBid(PerformanceGoalBidStrategy $performanceGoalAutoBid)
  {
    $this->performanceGoalAutoBid = $performanceGoalAutoBid;
  }
  
  public function getPerformanceGoalAutoBid()
  {
    return $this->performanceGoalAutoBid;
  }
  
  public function setYoutubeAndPartnersBid(YoutubeAndPartnersBiddingStrategy $youtubeAndPartnersBid)
  {
    $this->youtubeAndPartnersBid = $youtubeAndPartnersBid;
  }
  
  public function getYoutubeAndPartnersBid()
  {
    return $this->youtubeAndPartnersBid;
  }
}


class_alias(BiddingStrategy::class, 'Google_Service_DisplayVideo_BiddingStrategy');
