<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonUnifiedLocationAsset extends \Google\Collection
{
  
  public const LOCATION_OWNERSHIP_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const LOCATION_OWNERSHIP_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const LOCATION_OWNERSHIP_TYPE_BUSINESS_OWNER = 'BUSINESS_OWNER';
  
  public const LOCATION_OWNERSHIP_TYPE_AFFILIATE = 'AFFILIATE';
  protected $collection_key = 'businessProfileLocations';
  protected $businessProfileLocationsType = GoogleAdsSearchads360V0CommonBusinessProfileLocation::class;
  protected $businessProfileLocationsDataType = 'array';
  
  public $locationOwnershipType;
  
  public $placeId;

  
  public function setBusinessProfileLocations($businessProfileLocations)
  {
    $this->businessProfileLocations = $businessProfileLocations;
  }
  
  public function getBusinessProfileLocations()
  {
    return $this->businessProfileLocations;
  }
  
  public function setLocationOwnershipType($locationOwnershipType)
  {
    $this->locationOwnershipType = $locationOwnershipType;
  }
  
  public function getLocationOwnershipType()
  {
    return $this->locationOwnershipType;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
}


class_alias(GoogleAdsSearchads360V0CommonUnifiedLocationAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonUnifiedLocationAsset');
