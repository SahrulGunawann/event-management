<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ZoneResourceSpec extends \Google\Model
{
  
  public const LOCATION_TYPE_LOCATION_TYPE_UNSPECIFIED = 'LOCATION_TYPE_UNSPECIFIED';
  
  public const LOCATION_TYPE_SINGLE_REGION = 'SINGLE_REGION';
  
  public const LOCATION_TYPE_MULTI_REGION = 'MULTI_REGION';
  
  public $locationType;

  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
}


class_alias(GoogleCloudDataplexV1ZoneResourceSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ZoneResourceSpec');
