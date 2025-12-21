<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainBackupRun extends \Google\Model
{
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATUS_FAILED = 'FAILED';
  
  public $endTime;
  protected $errorType = StorageDatabasecenterPartnerapiV1mainOperationError::class;
  protected $errorDataType = '';
  
  public $startTime;
  
  public $status;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(StorageDatabasecenterPartnerapiV1mainOperationError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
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
}


class_alias(StorageDatabasecenterPartnerapiV1mainBackupRun::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainBackupRun');
