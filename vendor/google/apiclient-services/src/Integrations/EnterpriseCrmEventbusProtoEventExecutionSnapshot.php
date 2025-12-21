<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoEventExecutionSnapshot extends \Google\Collection
{
  protected $collection_key = 'taskExecutionDetails';
  
  public $checkpointTaskNumber;
  
  public $clientId;
  protected $conditionResultsType = EnterpriseCrmEventbusProtoConditionResult::class;
  protected $conditionResultsDataType = 'array';
  protected $diffParamsType = EnterpriseCrmEventbusProtoEventParameters::class;
  protected $diffParamsDataType = '';
  
  public $eventExecutionInfoId;
  
  public $eventExecutionSnapshotId;
  protected $eventExecutionSnapshotMetadataType = EnterpriseCrmEventbusProtoEventExecutionSnapshotEventExecutionSnapshotMetadata::class;
  protected $eventExecutionSnapshotMetadataDataType = '';
  protected $eventParamsType = EnterpriseCrmEventbusProtoEventParameters::class;
  protected $eventParamsDataType = '';
  
  public $exceedMaxSize;
  
  public $snapshotTime;
  protected $taskExecutionDetailsType = EnterpriseCrmEventbusProtoTaskExecutionDetails::class;
  protected $taskExecutionDetailsDataType = 'array';
  
  public $taskName;
  
  public $workflowName;

  
  public function setCheckpointTaskNumber($checkpointTaskNumber)
  {
    $this->checkpointTaskNumber = $checkpointTaskNumber;
  }
  
  public function getCheckpointTaskNumber()
  {
    return $this->checkpointTaskNumber;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setConditionResults($conditionResults)
  {
    $this->conditionResults = $conditionResults;
  }
  
  public function getConditionResults()
  {
    return $this->conditionResults;
  }
  
  public function setDiffParams(EnterpriseCrmEventbusProtoEventParameters $diffParams)
  {
    $this->diffParams = $diffParams;
  }
  
  public function getDiffParams()
  {
    return $this->diffParams;
  }
  
  public function setEventExecutionInfoId($eventExecutionInfoId)
  {
    $this->eventExecutionInfoId = $eventExecutionInfoId;
  }
  
  public function getEventExecutionInfoId()
  {
    return $this->eventExecutionInfoId;
  }
  
  public function setEventExecutionSnapshotId($eventExecutionSnapshotId)
  {
    $this->eventExecutionSnapshotId = $eventExecutionSnapshotId;
  }
  
  public function getEventExecutionSnapshotId()
  {
    return $this->eventExecutionSnapshotId;
  }
  
  public function setEventExecutionSnapshotMetadata(EnterpriseCrmEventbusProtoEventExecutionSnapshotEventExecutionSnapshotMetadata $eventExecutionSnapshotMetadata)
  {
    $this->eventExecutionSnapshotMetadata = $eventExecutionSnapshotMetadata;
  }
  
  public function getEventExecutionSnapshotMetadata()
  {
    return $this->eventExecutionSnapshotMetadata;
  }
  
  public function setEventParams(EnterpriseCrmEventbusProtoEventParameters $eventParams)
  {
    $this->eventParams = $eventParams;
  }
  
  public function getEventParams()
  {
    return $this->eventParams;
  }
  
  public function setExceedMaxSize($exceedMaxSize)
  {
    $this->exceedMaxSize = $exceedMaxSize;
  }
  
  public function getExceedMaxSize()
  {
    return $this->exceedMaxSize;
  }
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
  
  public function setTaskExecutionDetails($taskExecutionDetails)
  {
    $this->taskExecutionDetails = $taskExecutionDetails;
  }
  
  public function getTaskExecutionDetails()
  {
    return $this->taskExecutionDetails;
  }
  
  public function setTaskName($taskName)
  {
    $this->taskName = $taskName;
  }
  
  public function getTaskName()
  {
    return $this->taskName;
  }
  
  public function setWorkflowName($workflowName)
  {
    $this->workflowName = $workflowName;
  }
  
  public function getWorkflowName()
  {
    return $this->workflowName;
  }
}


class_alias(EnterpriseCrmEventbusProtoEventExecutionSnapshot::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoEventExecutionSnapshot');
