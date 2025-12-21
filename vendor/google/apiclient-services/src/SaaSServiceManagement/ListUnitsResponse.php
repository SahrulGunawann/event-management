<?php


namespace Google\Service\SaaSServiceManagement;

class ListUnitsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $unitsType = Unit::class;
  protected $unitsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnits($units)
  {
    $this->units = $units;
  }
  
  public function getUnits()
  {
    return $this->units;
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


class_alias(ListUnitsResponse::class, 'Google_Service_SaaSServiceManagement_ListUnitsResponse');
