<?php


namespace Google\Service\SQLAdmin;

class InstancesListResponse extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $itemsType = DatabaseInstance::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  protected $warningsType = ApiWarning::class;
  protected $warningsDataType = 'array';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(InstancesListResponse::class, 'Google_Service_SQLAdmin_InstancesListResponse');
