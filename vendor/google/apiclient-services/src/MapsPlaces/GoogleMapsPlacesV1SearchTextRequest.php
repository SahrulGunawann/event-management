<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchTextRequest extends \Google\Collection
{
  
  public const RANK_PREFERENCE_RANK_PREFERENCE_UNSPECIFIED = 'RANK_PREFERENCE_UNSPECIFIED';
  
  public const RANK_PREFERENCE_DISTANCE = 'DISTANCE';
  
  public const RANK_PREFERENCE_RELEVANCE = 'RELEVANCE';
  protected $collection_key = 'priceLevels';
  protected $evOptionsType = GoogleMapsPlacesV1SearchTextRequestEVOptions::class;
  protected $evOptionsDataType = '';
  
  public $includePureServiceAreaBusinesses;
  
  public $includedType;
  
  public $languageCode;
  protected $locationBiasType = GoogleMapsPlacesV1SearchTextRequestLocationBias::class;
  protected $locationBiasDataType = '';
  protected $locationRestrictionType = GoogleMapsPlacesV1SearchTextRequestLocationRestriction::class;
  protected $locationRestrictionDataType = '';
  
  public $maxResultCount;
  
  public $minRating;
  
  public $openNow;
  
  public $pageSize;
  
  public $pageToken;
  
  public $priceLevels;
  
  public $rankPreference;
  
  public $regionCode;
  protected $routingParametersType = GoogleMapsPlacesV1RoutingParameters::class;
  protected $routingParametersDataType = '';
  protected $searchAlongRouteParametersType = GoogleMapsPlacesV1SearchTextRequestSearchAlongRouteParameters::class;
  protected $searchAlongRouteParametersDataType = '';
  
  public $strictTypeFiltering;
  
  public $textQuery;

  
  public function setEvOptions(GoogleMapsPlacesV1SearchTextRequestEVOptions $evOptions)
  {
    $this->evOptions = $evOptions;
  }
  
  public function getEvOptions()
  {
    return $this->evOptions;
  }
  
  public function setIncludePureServiceAreaBusinesses($includePureServiceAreaBusinesses)
  {
    $this->includePureServiceAreaBusinesses = $includePureServiceAreaBusinesses;
  }
  
  public function getIncludePureServiceAreaBusinesses()
  {
    return $this->includePureServiceAreaBusinesses;
  }
  
  public function setIncludedType($includedType)
  {
    $this->includedType = $includedType;
  }
  
  public function getIncludedType()
  {
    return $this->includedType;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLocationBias(GoogleMapsPlacesV1SearchTextRequestLocationBias $locationBias)
  {
    $this->locationBias = $locationBias;
  }
  
  public function getLocationBias()
  {
    return $this->locationBias;
  }
  
  public function setLocationRestriction(GoogleMapsPlacesV1SearchTextRequestLocationRestriction $locationRestriction)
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
  public function setMinRating($minRating)
  {
    $this->minRating = $minRating;
  }
  public function getMinRating()
  {
    return $this->minRating;
  }
  
  public function setOpenNow($openNow)
  {
    $this->openNow = $openNow;
  }
  
  public function getOpenNow()
  {
    return $this->openNow;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setPriceLevels($priceLevels)
  {
    $this->priceLevels = $priceLevels;
  }
  
  public function getPriceLevels()
  {
    return $this->priceLevels;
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
  
  public function setSearchAlongRouteParameters(GoogleMapsPlacesV1SearchTextRequestSearchAlongRouteParameters $searchAlongRouteParameters)
  {
    $this->searchAlongRouteParameters = $searchAlongRouteParameters;
  }
  
  public function getSearchAlongRouteParameters()
  {
    return $this->searchAlongRouteParameters;
  }
  
  public function setStrictTypeFiltering($strictTypeFiltering)
  {
    $this->strictTypeFiltering = $strictTypeFiltering;
  }
  
  public function getStrictTypeFiltering()
  {
    return $this->strictTypeFiltering;
  }
  
  public function setTextQuery($textQuery)
  {
    $this->textQuery = $textQuery;
  }
  
  public function getTextQuery()
  {
    return $this->textQuery;
  }
}


class_alias(GoogleMapsPlacesV1SearchTextRequest::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchTextRequest');
