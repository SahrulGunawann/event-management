<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversions extends \Google\Model
{
  
  public $targetCpa;
  
  public $targetCpaMicros;

  
  public function setTargetCpa($targetCpa)
  {
    $this->targetCpa = $targetCpa;
  }
  
  public function getTargetCpa()
  {
    return $this->targetCpa;
  }
  
  public function setTargetCpaMicros($targetCpaMicros)
  {
    $this->targetCpaMicros = $targetCpaMicros;
  }
  
  public function getTargetCpaMicros()
  {
    return $this->targetCpaMicros;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversions::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversions');
