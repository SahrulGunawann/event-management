<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoEventExecutionSnapshotEventExecutionSnapshotMetadata extends \Google\Collection
{
  protected $collection_key = 'ancestorTaskNumbers';
  
  public $ancestorIterationNumbers;
  
  public $ancestorTaskNumbers;
  
  public $eventAttemptNum;
  
  public $integrationName;
  
  public $taskAttemptNum;
  
  public $taskLabel;
  
  public $taskName;
  
  public $taskNumber;

  
  public function setAncestorIterationNumbers($ancestorIterationNumbers)
  {
    $this->ancestorIterationNumbers = $ancestorIterationNumbers;
  }
  
  public function getAncestorIterationNumbers()
  {
    return $this->ancestorIterationNumbers;
  }
  
  public function setAncestorTaskNumbers($ancestorTaskNumbers)
  {
    $this->ancestorTaskNumbers = $ancestorTaskNumbers;
  }
  
  public function getAncestorTaskNumbers()
  {
    return $this->ancestorTaskNumbers;
  }
  
  public function setEventAttemptNum($eventAttemptNum)
  {
    $this->eventAttemptNum = $eventAttemptNum;
  }
  
  public function getEventAttemptNum()
  {
    return $this->eventAttemptNum;
  }
  
  public function setIntegrationName($integrationName)
  {
    $this->integrationName = $integrationName;
  }
  
  public function getIntegrationName()
  {
    return $this->integrationName;
  }
  
  public function setTaskAttemptNum($taskAttemptNum)
  {
    $this->taskAttemptNum = $taskAttemptNum;
  }
  
  public function getTaskAttemptNum()
  {
    return $this->taskAttemptNum;
  }
  
  public function setTaskLabel($taskLabel)
  {
    $this->taskLabel = $taskLabel;
  }
  
  public function getTaskLabel()
  {
    return $this->taskLabel;
  }
  
  public function setTaskName($taskName)
  {
    $this->taskName = $taskName;
  }
  
  public function getTaskName()
  {
    return $this->taskName;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
}


class_alias(EnterpriseCrmEventbusProtoEventExecutionSnapshotEventExecutionSnapshotMetadata::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoEventExecutionSnapshotEventExecutionSnapshotMetadata');
