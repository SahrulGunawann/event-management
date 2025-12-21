<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersListErrorsResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = InstanceManagedByIgmError::class;
  protected $itemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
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


class_alias(RegionInstanceGroupManagersListErrorsResponse::class, 'Google_Service_Compute_RegionInstanceGroupManagersListErrorsResponse');
