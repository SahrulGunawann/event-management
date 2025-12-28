<?php


namespace Google\Service\Dataproc;

class BatchOperationMetadata extends \Google\Collection
{
  
  public const OPERATION_TYPE_BATCH_OPERATION_TYPE_UNSPECIFIED = 'BATCH_OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_BATCH = 'BATCH';
  protected $collection_key = 'warnings';
  
  public $batch;
  
  public $batchUuid;
  
  public $createTime;
  
  public $description;
  
  public $doneTime;
  
  public $labels;
  
  public $operationType;
  
  public $warnings;

  
  public function setBatch($batch)
  {
    $this->batch = $batch;
  }
  
  public function getBatch()
  {
    return $this->batch;
  }
  
  public function setBatchUuid($batchUuid)
  {
    $this->batchUuid = $batchUuid;
  }
  
  public function getBatchUuid()
  {
    return $this->batchUuid;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDoneTime($doneTime)
  {
    $this->doneTime = $doneTime;
  }
  
  public function getDoneTime()
  {
    return $this->doneTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(BatchOperationMetadata::class, 'Google_Service_Dataproc_BatchOperationMetadata');
