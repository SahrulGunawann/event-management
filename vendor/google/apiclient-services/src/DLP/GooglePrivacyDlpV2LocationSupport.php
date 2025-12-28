<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LocationSupport extends \Google\Collection
{
  
  public const REGIONALIZATION_SCOPE_REGIONALIZATION_SCOPE_UNSPECIFIED = 'REGIONALIZATION_SCOPE_UNSPECIFIED';
  
  public const REGIONALIZATION_SCOPE_REGIONAL = 'REGIONAL';
  
  public const REGIONALIZATION_SCOPE_ANY_LOCATION = 'ANY_LOCATION';
  protected $collection_key = 'locations';
  
  public $locations;
  
  public $regionalizationScope;

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setRegionalizationScope($regionalizationScope)
  {
    $this->regionalizationScope = $regionalizationScope;
  }
  
  public function getRegionalizationScope()
  {
    return $this->regionalizationScope;
  }
}


class_alias(GooglePrivacyDlpV2LocationSupport::class, 'Google_Service_DLP_GooglePrivacyDlpV2LocationSupport');
