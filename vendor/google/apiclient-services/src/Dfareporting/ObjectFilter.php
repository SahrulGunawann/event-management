<?php


namespace Google\Service\Dfareporting;

class ObjectFilter extends \Google\Collection
{
  
  public const STATUS_NONE = 'NONE';
  
  public const STATUS_ASSIGNED = 'ASSIGNED';
  
  public const STATUS_ALL = 'ALL';
  protected $collection_key = 'objectIds';
  
  public $kind;
  
  public $objectIds;
  
  public $status;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setObjectIds($objectIds)
  {
    $this->objectIds = $objectIds;
  }
  
  public function getObjectIds()
  {
    return $this->objectIds;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ObjectFilter::class, 'Google_Service_Dfareporting_ObjectFilter');
