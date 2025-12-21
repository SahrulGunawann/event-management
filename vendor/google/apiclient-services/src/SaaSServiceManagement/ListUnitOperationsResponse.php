<?php


namespace Google\Service\SaaSServiceManagement;

class ListUnitOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $unitOperationsType = UnitOperation::class;
  protected $unitOperationsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnitOperations($unitOperations)
  {
    $this->unitOperations = $unitOperations;
  }
  
  public function getUnitOperations()
  {
    return $this->unitOperations;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListUnitOperationsResponse::class, 'Google_Service_SaaSServiceManagement_ListUnitOperationsResponse');
