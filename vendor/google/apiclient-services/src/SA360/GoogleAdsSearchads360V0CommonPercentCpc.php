<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonPercentCpc extends \Google\Model
{
  
  public $cpcBidCeilingMicros;
  
  public $enhancedCpcEnabled;

  
  public function setCpcBidCeilingMicros($cpcBidCeilingMicros)
  {
    $this->cpcBidCeilingMicros = $cpcBidCeilingMicros;
  }
  
  public function getCpcBidCeilingMicros()
  {
    return $this->cpcBidCeilingMicros;
  }
  
  public function setEnhancedCpcEnabled($enhancedCpcEnabled)
  {
    $this->enhancedCpcEnabled = $enhancedCpcEnabled;
  }
  
  public function getEnhancedCpcEnabled()
  {
    return $this->enhancedCpcEnabled;
  }
}


class_alias(GoogleAdsSearchads360V0CommonPercentCpc::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonPercentCpc');
