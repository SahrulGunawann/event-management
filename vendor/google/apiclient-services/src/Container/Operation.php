<?php


namespace Google\Service\Container;

class Operation extends \Google\Collection
{
  
  public const OPERATION_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE_CLUSTER = 'CREATE_CLUSTER';
  
  public const OPERATION_TYPE_DELETE_CLUSTER = 'DELETE_CLUSTER';
  
  public const OPERATION_TYPE_UPGRADE_MASTER = 'UPGRADE_MASTER';
  
  public const OPERATION_TYPE_UPGRADE_NODES = 'UPGRADE_NODES';
  
  public const OPERATION_TYPE_REPAIR_CLUSTER = 'REPAIR_CLUSTER';
  
  public const OPERATION_TYPE_UPDATE_CLUSTER = 'UPDATE_CLUSTER';
  
  public const OPERATION_TYPE_CREATE_NODE_POOL = 'CREATE_NODE_POOL';
  
  public const OPERATION_TYPE_DELETE_NODE_POOL = 'DELETE_NODE_POOL';
  
  public const OPERATION_TYPE_SET_NODE_POOL_MANAGEMENT = 'SET_NODE_POOL_MANAGEMENT';
  
  public const OPERATION_TYPE_AUTO_REPAIR_NODES = 'AUTO_REPAIR_NODES';
  
  public const OPERATION_TYPE_AUTO_UPGRADE_NODES = 'AUTO_UPGRADE_NODES';
  
  public const OPERATION_TYPE_SET_LABELS = 'SET_LABELS';
  
  public const OPERATION_TYPE_SET_MASTER_AUTH = 'SET_MASTER_AUTH';
  
  public const OPERATION_TYPE_SET_NODE_POOL_SIZE = 'SET_NODE_POOL_SIZE';
  
  public const OPERATION_TYPE_SET_NETWORK_POLICY = 'SET_NETWORK_POLICY';
  
  public const OPERATION_TYPE_SET_MAINTENANCE_POLICY = 'SET_MAINTENANCE_POLICY';
  
  public const OPERATION_TYPE_RESIZE_CLUSTER = 'RESIZE_CLUSTER';
  
  public const OPERATION_TYPE_FLEET_FEATURE_UPGRADE = 'FLEET_FEATURE_UPGRADE';
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_DONE = 'DONE';
  
  public const STATUS_ABORTING = 'ABORTING';
  protected $collection_key = 'nodepoolConditions';
  protected $clusterConditionsType = StatusCondition::class;
  protected $clusterConditionsDataType = 'array';
  
  public $detail;
  
  public $endTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $location;
  
  public $name;
  protected $nodepoolConditionsType = StatusCondition::class;
  protected $nodepoolConditionsDataType = 'array';
  
  public $operationType;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';
  
  public $selfLink;
  
  public $startTime;
  
  public $status;
  
  public $statusMessage;
  
  public $targetLink;
  
  public $zone;

  
  public function setClusterConditions($clusterConditions)
  {
    $this->clusterConditions = $clusterConditions;
  }
  
  public function getClusterConditions()
  {
    return $this->clusterConditions;
  }
  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodepoolConditions($nodepoolConditions)
  {
    $this->nodepoolConditions = $nodepoolConditions;
  }
  
  public function getNodepoolConditions()
  {
    return $this->nodepoolConditions;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setTargetLink($targetLink)
  {
    $this->targetLink = $targetLink;
  }
  
  public function getTargetLink()
  {
    return $this->targetLink;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Operation::class, 'Google_Service_Container_Operation');
