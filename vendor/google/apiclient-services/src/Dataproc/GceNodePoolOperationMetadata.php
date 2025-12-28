<?php


namespace Google\Service\Dataproc;

class GceNodePoolOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'warnings';
  
  public $clusterUuid;
  
  public $description;
  
  public $gceNodePoolId;
  
  public $labels;
  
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
  
  public function setGceNodePoolId($gceNodePoolId)
  {
    $this->gceNodePoolId = $gceNodePoolId;
  }
  
  public function getGceNodePoolId()
  {
    return $this->gceNodePoolId;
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


class_alias(GceNodePoolOperationMetadata::class, 'Google_Service_Dataproc_GceNodePoolOperationMetadata');
