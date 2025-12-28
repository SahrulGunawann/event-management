<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetSpend extends \Google\Model
{
  
  public $cpcBidCeilingMicros;
  
  public $targetSpendMicros;

  
  public function setCpcBidCeilingMicros($cpcBidCeilingMicros)
  {
    $this->cpcBidCeilingMicros = $cpcBidCeilingMicros;
  }
  
  public function getCpcBidCeilingMicros()
  {
    return $this->cpcBidCeilingMicros;
  }
  
  public function setTargetSpendMicros($targetSpendMicros)
  {
    $this->targetSpendMicros = $targetSpendMicros;
  }
  
  public function getTargetSpendMicros()
  {
    return $this->targetSpendMicros;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetSpend::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetSpend');
