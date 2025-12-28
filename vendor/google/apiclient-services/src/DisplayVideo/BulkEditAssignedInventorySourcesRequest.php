<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedInventorySourcesRequest extends \Google\Collection
{
  protected $collection_key = 'deletedAssignedInventorySources';
  
  public $advertiserId;
  protected $createdAssignedInventorySourcesType = AssignedInventorySource::class;
  protected $createdAssignedInventorySourcesDataType = 'array';
  
  public $deletedAssignedInventorySources;
  
  public $partnerId;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setCreatedAssignedInventorySources($createdAssignedInventorySources)
  {
    $this->createdAssignedInventorySources = $createdAssignedInventorySources;
  }
  
  public function getCreatedAssignedInventorySources()
  {
    return $this->createdAssignedInventorySources;
  }
  
  public function setDeletedAssignedInventorySources($deletedAssignedInventorySources)
  {
    $this->deletedAssignedInventorySources = $deletedAssignedInventorySources;
  }
  
  public function getDeletedAssignedInventorySources()
  {
    return $this->deletedAssignedInventorySources;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
}


class_alias(BulkEditAssignedInventorySourcesRequest::class, 'Google_Service_DisplayVideo_BulkEditAssignedInventorySourcesRequest');
