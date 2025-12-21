<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecutionSnapshotExecutionSnapshotMetadata extends \Google\Collection
{
  protected $collection_key = 'ancestorTaskNumbers';
  
  public $ancestorIterationNumbers;
  
  public $ancestorTaskNumbers;
  
  public $executionAttempt;
  
  public $integrationName;
  
  public $task;
  
  public $taskAttempt;
  
  public $taskLabel;
  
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
  
  public function setExecutionAttempt($executionAttempt)
  {
    $this->executionAttempt = $executionAttempt;
  }
  
  public function getExecutionAttempt()
  {
    return $this->executionAttempt;
  }
  
  public function setIntegrationName($integrationName)
  {
    $this->integrationName = $integrationName;
  }
  
  public function getIntegrationName()
  {
    return $this->integrationName;
  }
  
  public function setTask($task)
  {
    $this->task = $task;
  }
  
  public function getTask()
  {
    return $this->task;
  }
  
  public function setTaskAttempt($taskAttempt)
  {
    $this->taskAttempt = $taskAttempt;
  }
  
  public function getTaskAttempt()
  {
    return $this->taskAttempt;
  }
  
  public function setTaskLabel($taskLabel)
  {
    $this->taskLabel = $taskLabel;
  }
  
  public function getTaskLabel()
  {
    return $this->taskLabel;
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


class_alias(GoogleCloudIntegrationsV1alphaExecutionSnapshotExecutionSnapshotMetadata::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecutionSnapshotExecutionSnapshotMetadata');
