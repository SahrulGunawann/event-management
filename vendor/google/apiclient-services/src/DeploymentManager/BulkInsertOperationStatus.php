<?php


namespace Google\Service\DeploymentManager;

class BulkInsertOperationStatus extends \Google\Model
{
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_ROLLING_BACK = 'ROLLING_BACK';
  
  public const STATUS_DONE = 'DONE';
  
  public $createdVmCount;
  
  public $deletedVmCount;
  
  public $failedToCreateVmCount;
  
  public $status;
  
  public $targetVmCount;

  
  public function setCreatedVmCount($createdVmCount)
  {
    $this->createdVmCount = $createdVmCount;
  }
  
  public function getCreatedVmCount()
  {
    return $this->createdVmCount;
  }
  
  public function setDeletedVmCount($deletedVmCount)
  {
    $this->deletedVmCount = $deletedVmCount;
  }
  
  public function getDeletedVmCount()
  {
    return $this->deletedVmCount;
  }
  
  public function setFailedToCreateVmCount($failedToCreateVmCount)
  {
    $this->failedToCreateVmCount = $failedToCreateVmCount;
  }
  
  public function getFailedToCreateVmCount()
  {
    return $this->failedToCreateVmCount;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetVmCount($targetVmCount)
  {
    $this->targetVmCount = $targetVmCount;
  }
  
  public function getTargetVmCount()
  {
    return $this->targetVmCount;
  }
}


class_alias(BulkInsertOperationStatus::class, 'Google_Service_DeploymentManager_BulkInsertOperationStatus');
