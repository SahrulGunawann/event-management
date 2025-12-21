<?php


namespace Google\Service\BigtableAdmin;

class ListAppProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'failedLocations';
  protected $appProfilesType = AppProfile::class;
  protected $appProfilesDataType = 'array';
  
  public $failedLocations;
  
  public $nextPageToken;

  
  public function setAppProfiles($appProfiles)
  {
    $this->appProfiles = $appProfiles;
  }
  
  public function getAppProfiles()
  {
    return $this->appProfiles;
  }
  
  public function setFailedLocations($failedLocations)
  {
    $this->failedLocations = $failedLocations;
  }
  
  public function getFailedLocations()
  {
    return $this->failedLocations;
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


class_alias(ListAppProfilesResponse::class, 'Google_Service_BigtableAdmin_ListAppProfilesResponse');
