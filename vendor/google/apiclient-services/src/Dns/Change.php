<?php


namespace Google\Service\Dns;

class Change extends \Google\Collection
{
  public const STATUS_pending = 'pending';
  public const STATUS_done = 'done';
  protected $collection_key = 'deletions';
  protected $additionsType = ResourceRecordSet::class;
  protected $additionsDataType = 'array';
  protected $deletionsType = ResourceRecordSet::class;
  protected $deletionsDataType = 'array';
  
  public $id;
  
  public $isServing;
  
  public $kind;
  
  public $startTime;
  
  public $status;

  
  public function setAdditions($additions)
  {
    $this->additions = $additions;
  }
  
  public function getAdditions()
  {
    return $this->additions;
  }
  
  public function setDeletions($deletions)
  {
    $this->deletions = $deletions;
  }
  
  public function getDeletions()
  {
    return $this->deletions;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsServing($isServing)
  {
    $this->isServing = $isServing;
  }
  
  public function getIsServing()
  {
    return $this->isServing;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(Change::class, 'Google_Service_Dns_Change');
