<?php


namespace Google\Service\Dataproc;

class Batch extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'stateHistory';
  
  public $createTime;
  
  public $creator;
  protected $environmentConfigType = EnvironmentConfig::class;
  protected $environmentConfigDataType = '';
  
  public $labels;
  
  public $name;
  
  public $operation;
  protected $pysparkBatchType = PySparkBatch::class;
  protected $pysparkBatchDataType = '';
  protected $runtimeConfigType = RuntimeConfig::class;
  protected $runtimeConfigDataType = '';
  protected $runtimeInfoType = RuntimeInfo::class;
  protected $runtimeInfoDataType = '';
  protected $sparkBatchType = SparkBatch::class;
  protected $sparkBatchDataType = '';
  protected $sparkRBatchType = SparkRBatch::class;
  protected $sparkRBatchDataType = '';
  protected $sparkSqlBatchType = SparkSqlBatch::class;
  protected $sparkSqlBatchDataType = '';
  
  public $state;
  protected $stateHistoryType = StateHistory::class;
  protected $stateHistoryDataType = 'array';
  
  public $stateMessage;
  
  public $stateTime;
  
  public $uuid;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setEnvironmentConfig(EnvironmentConfig $environmentConfig)
  {
    $this->environmentConfig = $environmentConfig;
  }
  
  public function getEnvironmentConfig()
  {
    return $this->environmentConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setPysparkBatch(PySparkBatch $pysparkBatch)
  {
    $this->pysparkBatch = $pysparkBatch;
  }
  
  public function getPysparkBatch()
  {
    return $this->pysparkBatch;
  }
  
  public function setRuntimeConfig(RuntimeConfig $runtimeConfig)
  {
    $this->runtimeConfig = $runtimeConfig;
  }
  
  public function getRuntimeConfig()
  {
    return $this->runtimeConfig;
  }
  
  public function setRuntimeInfo(RuntimeInfo $runtimeInfo)
  {
    $this->runtimeInfo = $runtimeInfo;
  }
  
  public function getRuntimeInfo()
  {
    return $this->runtimeInfo;
  }
  
  public function setSparkBatch(SparkBatch $sparkBatch)
  {
    $this->sparkBatch = $sparkBatch;
  }
  
  public function getSparkBatch()
  {
    return $this->sparkBatch;
  }
  
  public function setSparkRBatch(SparkRBatch $sparkRBatch)
  {
    $this->sparkRBatch = $sparkRBatch;
  }
  
  public function getSparkRBatch()
  {
    return $this->sparkRBatch;
  }
  
  public function setSparkSqlBatch(SparkSqlBatch $sparkSqlBatch)
  {
    $this->sparkSqlBatch = $sparkSqlBatch;
  }
  
  public function getSparkSqlBatch()
  {
    return $this->sparkSqlBatch;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateHistory($stateHistory)
  {
    $this->stateHistory = $stateHistory;
  }
  
  public function getStateHistory()
  {
    return $this->stateHistory;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
  
  public function setStateTime($stateTime)
  {
    $this->stateTime = $stateTime;
  }
  
  public function getStateTime()
  {
    return $this->stateTime;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(Batch::class, 'Google_Service_Dataproc_Batch');
