<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedLocationsRequest extends \Google\Collection
{
  protected $collection_key = 'deletedAssignedLocations';
  protected $createdAssignedLocationsType = AssignedLocation::class;
  protected $createdAssignedLocationsDataType = 'array';
  
  public $deletedAssignedLocations;

  
  public function setCreatedAssignedLocations($createdAssignedLocations)
  {
    $this->createdAssignedLocations = $createdAssignedLocations;
  }
  
  public function getCreatedAssignedLocations()
  {
    return $this->createdAssignedLocations;
  }
  
  public function setDeletedAssignedLocations($deletedAssignedLocations)
  {
    $this->deletedAssignedLocations = $deletedAssignedLocations;
  }
  
  public function getDeletedAssignedLocations()
  {
    return $this->deletedAssignedLocations;
  }
}


class_alias(BulkEditAssignedLocationsRequest::class, 'Google_Service_DisplayVideo_BulkEditAssignedLocationsRequest');
