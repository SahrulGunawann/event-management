<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedInventorySourcesResponse extends \Google\Collection
{
  protected $collection_key = 'assignedInventorySources';
  protected $assignedInventorySourcesType = AssignedInventorySource::class;
  protected $assignedInventorySourcesDataType = 'array';

  
  public function setAssignedInventorySources($assignedInventorySources)
  {
    $this->assignedInventorySources = $assignedInventorySources;
  }
  
  public function getAssignedInventorySources()
  {
    return $this->assignedInventorySources;
  }
}


class_alias(BulkEditAssignedInventorySourcesResponse::class, 'Google_Service_DisplayVideo_BulkEditAssignedInventorySourcesResponse');
