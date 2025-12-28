<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonLocationGroupInfo extends \Google\Collection
{
  
  public const RADIUS_UNITS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const RADIUS_UNITS_UNKNOWN = 'UNKNOWN';
  
  public const RADIUS_UNITS_METERS = 'METERS';
  
  public const RADIUS_UNITS_MILES = 'MILES';
  
  public const RADIUS_UNITS_MILLI_MILES = 'MILLI_MILES';
  protected $collection_key = 'geoTargetConstants';
  
  public $feedItemSets;
  
  public $geoTargetConstants;
  
  public $radius;
  
  public $radiusUnits;

  
  public function setFeedItemSets($feedItemSets)
  {
    $this->feedItemSets = $feedItemSets;
  }
  
  public function getFeedItemSets()
  {
    return $this->feedItemSets;
  }
  
  public function setGeoTargetConstants($geoTargetConstants)
  {
    $this->geoTargetConstants = $geoTargetConstants;
  }
  
  public function getGeoTargetConstants()
  {
    return $this->geoTargetConstants;
  }
  
  public function setRadius($radius)
  {
    $this->radius = $radius;
  }
  
  public function getRadius()
  {
    return $this->radius;
  }
  
  public function setRadiusUnits($radiusUnits)
  {
    $this->radiusUnits = $radiusUnits;
  }
  
  public function getRadiusUnits()
  {
    return $this->radiusUnits;
  }
}


class_alias(GoogleAdsSearchads360V0CommonLocationGroupInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonLocationGroupInfo');
