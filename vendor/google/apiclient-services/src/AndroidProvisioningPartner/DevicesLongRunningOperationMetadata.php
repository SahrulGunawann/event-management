<?php


namespace Google\Service\AndroidProvisioningPartner;

class DevicesLongRunningOperationMetadata extends \Google\Model
{
  
  public const PROCESSING_STATUS_BATCH_PROCESS_STATUS_UNSPECIFIED = 'BATCH_PROCESS_STATUS_UNSPECIFIED';
  
  public const PROCESSING_STATUS_BATCH_PROCESS_PENDING = 'BATCH_PROCESS_PENDING';
  
  public const PROCESSING_STATUS_BATCH_PROCESS_IN_PROGRESS = 'BATCH_PROCESS_IN_PROGRESS';
  
  public const PROCESSING_STATUS_BATCH_PROCESS_PROCESSED = 'BATCH_PROCESS_PROCESSED';
  
  public $devicesCount;
  
  public $processingStatus;
  
  public $progress;

  
  public function setDevicesCount($devicesCount)
  {
    $this->devicesCount = $devicesCount;
  }
  
  public function getDevicesCount()
  {
    return $this->devicesCount;
  }
  
  public function setProcessingStatus($processingStatus)
  {
    $this->processingStatus = $processingStatus;
  }
  
  public function getProcessingStatus()
  {
    return $this->processingStatus;
  }
  
  public function setProgress($progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
}


class_alias(DevicesLongRunningOperationMetadata::class, 'Google_Service_AndroidProvisioningPartner_DevicesLongRunningOperationMetadata');
