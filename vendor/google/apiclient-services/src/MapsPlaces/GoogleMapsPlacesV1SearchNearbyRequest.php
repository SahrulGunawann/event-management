<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchNearbyRequest extends \Google\Collection
{
  
  public const RANK_PREFERENCE_RANK_PREFERENCE_UNSPECIFIED = 'RANK_PREFERENCE_UNSPECIFIED';
  
  public const RANK_PREFERENCE_DISTANCE = 'DISTANCE';
  
  public const RANK_PREFERENCE_POPULARITY = 'POPULARITY';
  protected $collection_key = 'includedTypes';
  
  public $excludedPrimaryTypes;
  
  public $excludedTypes;
  
  public $includedPrimaryTypes;
  
  public $includedTypes;
  
  public $languageCode;
  protected $locationRestrictionType = GoogleMapsPlacesV1SearchNearbyRequestLocationRestriction::class;
  protected $locationRestrictionDataType = '';
  
  public $maxResultCount;
  
  public $rankPreference;
  
  public $regionCode;
  protected $routingParametersType = GoogleMapsPlacesV1RoutingParameters::class;
  protected $routingParametersDataType = '';

  
  public function setExcludedPrimaryTypes($excludedPrimaryTypes)
  {
    $this->excludedPrimaryTypes = $excludedPrimaryTypes;
  }
  
  public function getExcludedPrimaryTypes()
  {
    return $this->excludedPrimaryTypes;
  }
  
  public function setExcludedTypes($excludedTypes)
  {
    $this->excludedTypes = $excludedTypes;
  }
  
  public function getExcludedTypes()
  {
    return $this->excludedTypes;
  }
  
  public function setIncludedPrimaryTypes($includedPrimaryTypes)
  {
    $this->includedPrimaryTypes = $includedPrimaryTypes;
  }
  
  public function getIncludedPrimaryTypes()
  {
    return $this->includedPrimaryTypes;
  }
  
  public function setIncludedTypes($includedTypes)
  {
    $this->includedTypes = $includedTypes;
  }
  
  public function getIncludedTypes()
  {
    return $this->includedTypes;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLocationRestriction(GoogleMapsPlacesV1SearchNearbyRequestLocationRestriction $locationRestriction)
  {
    $this->locationRestriction = $locationRestriction;
  }
  
  public function getLocationRestriction()
  {
    return $this->locationRestriction;
  }
  
  public function setMaxResultCount($maxResultCount)
  {
    $this->maxResultCount = $maxResultCount;
  }
  
  public function getMaxResultCount()
  {
    return $this->maxResultCount;
  }
  
  public function setRankPreference($rankPreference)
  {
    $this->rankPreference = $rankPreference;
  }
  
  public function getRankPreference()
  {
    return $this->rankPreference;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setRoutingParameters(GoogleMapsPlacesV1RoutingParameters $routingParameters)
  {
    $this->routingParameters = $routingParameters;
  }
  
  public function getRoutingParameters()
  {
    return $this->routingParameters;
  }
}


class_alias(GoogleMapsPlacesV1SearchNearbyRequest::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchNearbyRequest');
