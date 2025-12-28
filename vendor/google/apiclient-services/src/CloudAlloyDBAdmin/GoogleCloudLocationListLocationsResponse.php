<?php


namespace Google\Service\CloudAlloyDBAdmin;

class GoogleCloudLocationListLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $locationsType = GoogleCloudLocationLocation::class;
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


class_alias(GoogleCloudLocationListLocationsResponse::class, 'Google_Service_CloudAlloyDBAdmin_GoogleCloudLocationListLocationsResponse');
