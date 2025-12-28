<?php


namespace Google\Service\StorageBatchOperations;

class ObjectRetention extends \Google\Model
{
  
  public const RETENTION_MODE_RETENTION_MODE_UNSPECIFIED = 'RETENTION_MODE_UNSPECIFIED';
  
  public const RETENTION_MODE_LOCKED = 'LOCKED';
  
  public const RETENTION_MODE_UNLOCKED = 'UNLOCKED';
  
  public $retainUntilTime;
  
  public $retentionMode;

  
  public function setRetainUntilTime($retainUntilTime)
  {
    $this->retainUntilTime = $retainUntilTime;
  }
  
  public function getRetainUntilTime()
  {
    return $this->retainUntilTime;
  }
  
  public function setRetentionMode($retentionMode)
  {
    $this->retentionMode = $retentionMode;
  }
  
  public function getRetentionMode()
  {
    return $this->retentionMode;
  }
}


class_alias(ObjectRetention::class, 'Google_Service_StorageBatchOperations_ObjectRetention');
