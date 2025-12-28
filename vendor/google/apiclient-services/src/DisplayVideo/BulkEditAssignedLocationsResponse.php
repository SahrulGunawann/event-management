<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'assignedLocations';
  protected $assignedLocationsType = AssignedLocation::class;
  protected $assignedLocationsDataType = 'array';

  
  public function setAssignedLocations($assignedLocations)
  {
    $this->assignedLocations = $assignedLocations;
  }
  
  public function getAssignedLocations()
  {
    return $this->assignedLocations;
  }
}


class_alias(BulkEditAssignedLocationsResponse::class, 'Google_Service_DisplayVideo_BulkEditAssignedLocationsResponse');
