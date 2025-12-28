<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoEventExecutionSnapshot extends \Google\Collection
{
  protected $collection_key = 'taskExecutionDetails';
  
  public $checkpointTaskNumber;
  protected $conditionResultsType = EnterpriseCrmEventbusProtoConditionResult::class;
  protected $conditionResultsDataType = 'array';
  protected $diffParamsType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $diffParamsDataType = '';
  
  public $eventExecutionInfoId;
  
  public $eventExecutionSnapshotId;
  protected $eventExecutionSnapshotMetadataType = EnterpriseCrmEventbusProtoEventExecutionSnapshotEventExecutionSnapshotMetadata::class;
  protected $eventExecutionSnapshotMetadataDataType = '';
  protected $eventParamsType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $eventParamsDataType = '';
  
  public $snapshotTime;
  protected $taskExecutionDetailsType = EnterpriseCrmEventbusProtoTaskExecutionDetails::class;
  protected $taskExecutionDetailsDataType = 'array';
  
  public $taskName;

  
  public function setCheckpointTaskNumber($checkpointTaskNumber)
  {
    $this->checkpointTaskNumber = $checkpointTaskNumber;
  }
  
  public function getCheckpointTaskNumber()
  {
    return $this->checkpointTaskNumber;
  }
  
  public function setConditionResults($conditionResults)
  {
    $this->conditionResults = $conditionResults;
  }
  
  public function getConditionResults()
  {
    return $this->conditionResults;
  }
  
  public function setDiffParams(EnterpriseCrmFrontendsEventbusProtoEventParameters $diffParams)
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
  
  public function setEventParams(EnterpriseCrmFrontendsEventbusProtoEventParameters $eventParams)
  {
    $this->eventParams = $eventParams;
  }
  
  public function getEventParams()
  {
    return $this->eventParams;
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
}


class_alias(EnterpriseCrmFrontendsEventbusProtoEventExecutionSnapshot::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoEventExecutionSnapshot');
