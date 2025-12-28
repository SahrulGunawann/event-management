<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ListLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $locationsType = GoogleCloudMlV1Location::class;
  protected $locationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudMlV1ListLocationsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ListLocationsResponse');
