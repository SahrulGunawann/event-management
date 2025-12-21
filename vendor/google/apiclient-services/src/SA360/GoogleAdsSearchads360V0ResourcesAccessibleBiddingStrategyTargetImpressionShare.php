<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetImpressionShare extends \Google\Model
{
  
  public const LOCATION_UNSPECIFIED = 'UNSPECIFIED';
  
  public const LOCATION_UNKNOWN = 'UNKNOWN';
  
  public const LOCATION_ANYWHERE_ON_PAGE = 'ANYWHERE_ON_PAGE';
  
  public const LOCATION_TOP_OF_PAGE = 'TOP_OF_PAGE';
  
  public const LOCATION_ABSOLUTE_TOP_OF_PAGE = 'ABSOLUTE_TOP_OF_PAGE';
  
  public $cpcBidCeilingMicros;
  
  public $location;
  
  public $locationFractionMicros;

  
  public function setCpcBidCeilingMicros($cpcBidCeilingMicros)
  {
    $this->cpcBidCeilingMicros = $cpcBidCeilingMicros;
  }
  
  public function getCpcBidCeilingMicros()
  {
    return $this->cpcBidCeilingMicros;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setLocationFractionMicros($locationFractionMicros)
  {
    $this->locationFractionMicros = $locationFractionMicros;
  }
  
  public function getLocationFractionMicros()
  {
    return $this->locationFractionMicros;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetImpressionShare::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetImpressionShare');
