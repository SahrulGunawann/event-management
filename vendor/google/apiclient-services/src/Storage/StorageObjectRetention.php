<?php


namespace Google\Service\Storage;

class StorageObjectRetention extends \Google\Model
{
  
  public $mode;
  
  public $retainUntilTime;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setRetainUntilTime($retainUntilTime)
  {
    $this->retainUntilTime = $retainUntilTime;
  }
  
  public function getRetainUntilTime()
  {
    return $this->retainUntilTime;
  }
}


class_alias(StorageObjectRetention::class, 'Google_Service_Storage_StorageObjectRetention');
