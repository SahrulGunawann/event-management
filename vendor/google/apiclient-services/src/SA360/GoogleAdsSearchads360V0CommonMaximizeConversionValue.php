<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonMaximizeConversionValue extends \Google\Model
{
  
  public $cpcBidCeilingMicros;
  
  public $cpcBidFloorMicros;
  
  public $targetRoas;

  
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
  public function setTargetRoas($targetRoas)
  {
    $this->targetRoas = $targetRoas;
  }
  public function getTargetRoas()
  {
    return $this->targetRoas;
  }
}


class_alias(GoogleAdsSearchads360V0CommonMaximizeConversionValue::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonMaximizeConversionValue');
