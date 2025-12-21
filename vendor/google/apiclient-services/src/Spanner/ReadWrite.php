<?php


namespace Google\Service\Spanner;

class ReadWrite extends \Google\Model
{
  
  public const READ_LOCK_MODE_READ_LOCK_MODE_UNSPECIFIED = 'READ_LOCK_MODE_UNSPECIFIED';
  
  public const READ_LOCK_MODE_PESSIMISTIC = 'PESSIMISTIC';
  
  public const READ_LOCK_MODE_OPTIMISTIC = 'OPTIMISTIC';
  
  public $multiplexedSessionPreviousTransactionId;
  
  public $readLockMode;

  
  public function setMultiplexedSessionPreviousTransactionId($multiplexedSessionPreviousTransactionId)
  {
    $this->multiplexedSessionPreviousTransactionId = $multiplexedSessionPreviousTransactionId;
  }
  
  public function getMultiplexedSessionPreviousTransactionId()
  {
    return $this->multiplexedSessionPreviousTransactionId;
  }
  
  public function setReadLockMode($readLockMode)
  {
    $this->readLockMode = $readLockMode;
  }
  
  public function getReadLockMode()
  {
    return $this->readLockMode;
  }
}


class_alias(ReadWrite::class, 'Google_Service_Spanner_ReadWrite');
