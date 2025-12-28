<?php


namespace Google\Service\CloudRedis;

class BackupRun extends \Google\Model
{
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATUS_FAILED = 'FAILED';
  
  public $endTime;
  protected $errorType = OperationError::class;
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
  
  public function setError(OperationError $error)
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


class_alias(BackupRun::class, 'Google_Service_CloudRedis_BackupRun');
