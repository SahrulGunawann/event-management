<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonMaximizeConversions extends \Google\Model
{
  
  public $cpcBidCeilingMicros;
  
  public $cpcBidFloorMicros;
  
  public $targetCpaMicros;

  
  public function setCpcBidCeilingMicros($cpcBidCeilingMicros)
  {
    $this->cpcBidCeilingMicros = $cpcBidCeilingMicros;
  }
  
  public function getCpcBidCeilingMicros()
  {
    return $this->cpcBidCeilingMicros;
  }
  
  public function setCpcBidFloorMicros($cpcBidFloorMicros)
  {
    $this->cpcBidFloorMicros = $cpcBidFloorMicros;
  }
  
  public function getCpcBidFloorMicros()
  {
    return $this->cpcBidFloorMicros;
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


class_alias(GoogleAdsSearchads360V0CommonMaximizeConversions::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonMaximizeConversions');
