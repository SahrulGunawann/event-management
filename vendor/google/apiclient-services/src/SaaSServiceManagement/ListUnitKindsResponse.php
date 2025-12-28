<?php


namespace Google\Service\SaaSServiceManagement;

class ListUnitKindsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $unitKindsType = UnitKind::class;
  protected $unitKindsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnitKinds($unitKinds)
  {
    $this->unitKinds = $unitKinds;
  }
  
  public function getUnitKinds()
  {
    return $this->unitKinds;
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


class_alias(ListUnitKindsResponse::class, 'Google_Service_SaaSServiceManagement_ListUnitKindsResponse');
