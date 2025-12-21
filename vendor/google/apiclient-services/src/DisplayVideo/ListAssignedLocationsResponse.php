<?php


namespace Google\Service\DisplayVideo;

class ListAssignedLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'assignedLocations';
  protected $assignedLocationsType = AssignedLocation::class;
  protected $assignedLocationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssignedLocations($assignedLocations)
  {
    $this->assignedLocations = $assignedLocations;
  }
  
  public function getAssignedLocations()
  {
    return $this->assignedLocations;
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


class_alias(ListAssignedLocationsResponse::class, 'Google_Service_DisplayVideo_ListAssignedLocationsResponse');
