<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoEventExecutionDetails extends \Google\Collection
{
  public const EVENT_EXECUTION_STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const EVENT_EXECUTION_STATE_ON_HOLD = 'ON_HOLD';
  
  public const EVENT_EXECUTION_STATE_IN_PROCESS = 'IN_PROCESS';
  
  public const EVENT_EXECUTION_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const EVENT_EXECUTION_STATE_FAILED = 'FAILED';
  
  public const EVENT_EXECUTION_STATE_CANCELED = 'CANCELED';
  
  public const EVENT_EXECUTION_STATE_RETRY_ON_HOLD = 'RETRY_ON_HOLD';
  
  public const EVENT_EXECUTION_STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'eventExecutionSnapshot';
  
  public $cancelReason;
  protected $eventAttemptStatsType = EnterpriseCrmEventbusProtoEventExecutionDetailsEventAttemptStats::class;
  protected $eventAttemptStatsDataType = 'array';
  protected $eventExecutionSnapshotType = EnterpriseCrmFrontendsEventbusProtoEventExecutionSnapshot::class;
  protected $eventExecutionSnapshotDataType = 'array';
  
  public $eventExecutionSnapshotsSize;
  
  public $eventExecutionState;
  
  public $eventRetriesFromBeginningCount;
  
  public $logFilePath;
  
  public $networkAddress;
  
  public $nextExecutionTime;
  
  public $ryeLockUnheldCount;

  
  public function setCancelReason($cancelReason)
  {
    $this->cancelReason = $cancelReason;
  }
  
  public function getCancelReason()
  {
    return $this->cancelReason;
  }
  
  public function setEventAttemptStats($eventAttemptStats)
  {
    $this->eventAttemptStats = $eventAttemptStats;
  }
  
  public function getEventAttemptStats()
  {
    return $this->eventAttemptStats;
  }
  
  public function setEventExecutionSnapshot($eventExecutionSnapshot)
  {
    $this->eventExecutionSnapshot = $eventExecutionSnapshot;
  }
  
  public function getEventExecutionSnapshot()
  {
    return $this->eventExecutionSnapshot;
  }
  
  public function setEventExecutionSnapshotsSize($eventExecutionSnapshotsSize)
  {
    $this->eventExecutionSnapshotsSize = $eventExecutionSnapshotsSize;
  }
  
  public function getEventExecutionSnapshotsSize()
  {
    return $this->eventExecutionSnapshotsSize;
  }
  
  public function setEventExecutionState($eventExecutionState)
  {
    $this->eventExecutionState = $eventExecutionState;
  }
  
  public function getEventExecutionState()
  {
    return $this->eventExecutionState;
  }
  
  public function setEventRetriesFromBeginningCount($eventRetriesFromBeginningCount)
  {
    $this->eventRetriesFromBeginningCount = $eventRetriesFromBeginningCount;
  }
  
  public function getEventRetriesFromBeginningCount()
  {
    return $this->eventRetriesFromBeginningCount;
  }
  
  public function setLogFilePath($logFilePath)
  {
    $this->logFilePath = $logFilePath;
  }
  
  public function getLogFilePath()
  {
    return $this->logFilePath;
  }
  
  public function setNetworkAddress($networkAddress)
  {
    $this->networkAddress = $networkAddress;
  }
  
  public function getNetworkAddress()
  {
    return $this->networkAddress;
  }
  
  public function setNextExecutionTime($nextExecutionTime)
  {
    $this->nextExecutionTime = $nextExecutionTime;
  }
  
  public function getNextExecutionTime()
  {
    return $this->nextExecutionTime;
  }
  
  public function setRyeLockUnheldCount($ryeLockUnheldCount)
  {
    $this->ryeLockUnheldCount = $ryeLockUnheldCount;
  }
  
  public function getRyeLockUnheldCount()
  {
    return $this->ryeLockUnheldCount;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoEventExecutionDetails::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoEventExecutionDetails');
