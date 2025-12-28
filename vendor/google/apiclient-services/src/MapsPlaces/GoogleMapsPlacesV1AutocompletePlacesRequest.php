<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AutocompletePlacesRequest extends \Google\Collection
{
  protected $collection_key = 'includedRegionCodes';
  
  public $includePureServiceAreaBusinesses;
  
  public $includeQueryPredictions;
  
  public $includedPrimaryTypes;
  
  public $includedRegionCodes;
  
  public $input;
  
  public $inputOffset;
  
  public $languageCode;
  protected $locationBiasType = GoogleMapsPlacesV1AutocompletePlacesRequestLocationBias::class;
  protected $locationBiasDataType = '';
  protected $locationRestrictionType = GoogleMapsPlacesV1AutocompletePlacesRequestLocationRestriction::class;
  protected $locationRestrictionDataType = '';
  protected $originType = GoogleTypeLatLng::class;
  protected $originDataType = '';
  
  public $regionCode;
  
  public $sessionToken;

  
  public function setIncludePureServiceAreaBusinesses($includePureServiceAreaBusinesses)
  {
    $this->includePureServiceAreaBusinesses = $includePureServiceAreaBusinesses;
  }
  
  public function getIncludePureServiceAreaBusinesses()
  {
    return $this->includePureServiceAreaBusinesses;
  }
  
  public function setIncludeQueryPredictions($includeQueryPredictions)
  {
    $this->includeQueryPredictions = $includeQueryPredictions;
  }
  
  public function getIncludeQueryPredictions()
  {
    return $this->includeQueryPredictions;
  }
  
  public function setIncludedPrimaryTypes($includedPrimaryTypes)
  {
    $this->includedPrimaryTypes = $includedPrimaryTypes;
  }
  
  public function getIncludedPrimaryTypes()
  {
    return $this->includedPrimaryTypes;
  }
  
  public function setIncludedRegionCodes($includedRegionCodes)
  {
    $this->includedRegionCodes = $includedRegionCodes;
  }
  
  public function getIncludedRegionCodes()
  {
    return $this->includedRegionCodes;
  }
  
  public function setInput($input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setInputOffset($inputOffset)
  {
    $this->inputOffset = $inputOffset;
  }
  
  public function getInputOffset()
  {
    return $this->inputOffset;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLocationBias(GoogleMapsPlacesV1AutocompletePlacesRequestLocationBias $locationBias)
  {
    $this->locationBias = $locationBias;
  }
  
  public function getLocationBias()
  {
    return $this->locationBias;
  }
  
  public function setLocationRestriction(GoogleMapsPlacesV1AutocompletePlacesRequestLocationRestriction $locationRestriction)
  {
    $this->locationRestriction = $locationRestriction;
  }
  
  public function getLocationRestriction()
  {
    return $this->locationRestriction;
  }
  
  public function setOrigin(GoogleTypeLatLng $origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setSessionToken($sessionToken)
  {
    $this->sessionToken = $sessionToken;
  }
  
  public function getSessionToken()
  {
    return $this->sessionToken;
  }
}


class_alias(GoogleMapsPlacesV1AutocompletePlacesRequest::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AutocompletePlacesRequest');
