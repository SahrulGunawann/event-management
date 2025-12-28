<?php


namespace Google\Service\Dataproc;

class NodeGroupOperationMetadata extends \Google\Collection
{
  
  public const OPERATION_TYPE_NODE_GROUP_OPERATION_TYPE_UNSPECIFIED = 'NODE_GROUP_OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE = 'CREATE';
  
  public const OPERATION_TYPE_UPDATE = 'UPDATE';
  
  public const OPERATION_TYPE_DELETE = 'DELETE';
  
  public const OPERATION_TYPE_RESIZE = 'RESIZE';
  
  public const OPERATION_TYPE_REPAIR = 'REPAIR';
  
  public const OPERATION_TYPE_UPDATE_LABELS = 'UPDATE_LABELS';
  
  public const OPERATION_TYPE_START = 'START';
  
  public const OPERATION_TYPE_STOP = 'STOP';
  
  public const OPERATION_TYPE_UPDATE_METADATA_CONFIG = 'UPDATE_METADATA_CONFIG';
  protected $collection_key = 'warnings';
  
  public $clusterUuid;
  
  public $description;
  
  public $labels;
  
  public $nodeGroupId;
  
  public $operationType;
  protected $statusType = ClusterOperationStatus::class;
  protected $statusDataType = '';
  protected $statusHistoryType = ClusterOperationStatus::class;
  protected $statusHistoryDataType = 'array';
  
  public $warnings;

  
  public function setClusterUuid($clusterUuid)
  {
    $this->clusterUuid = $clusterUuid;
  }
  
  public function getClusterUuid()
  {
    return $this->clusterUuid;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setNodeGroupId($nodeGroupId)
  {
    $this->nodeGroupId = $nodeGroupId;
  }
  
  public function getNodeGroupId()
  {
    return $this->nodeGroupId;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setStatus(ClusterOperationStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusHistory($statusHistory)
  {
    $this->statusHistory = $statusHistory;
  }
  
  public function getStatusHistory()
  {
    return $this->statusHistory;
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


class_alias(NodeGroupOperationMetadata::class, 'Google_Service_Dataproc_NodeGroupOperationMetadata');
