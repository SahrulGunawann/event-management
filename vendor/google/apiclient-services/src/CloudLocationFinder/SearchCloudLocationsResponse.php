<?php


namespace Google\Service\CloudLocationFinder;

class SearchCloudLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'cloudLocations';
  protected $cloudLocationsType = CloudLocation::class;
  protected $cloudLocationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCloudLocations($cloudLocations)
  {
    $this->cloudLocations = $cloudLocations;
  }
  
  public function getCloudLocations()
  {
    return $this->cloudLocations;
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


class_alias(SearchCloudLocationsResponse::class, 'Google_Service_CloudLocationFinder_SearchCloudLocationsResponse');
