<?php


namespace Google\Service\Storagetransfer;

class TransferOperation extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_ABORTED = 'ABORTED';
  
  public const STATUS_QUEUED = 'QUEUED';
  
  public const STATUS_SUSPENDING = 'SUSPENDING';
  protected $collection_key = 'errorBreakdowns';
  protected $countersType = TransferCounters::class;
  protected $countersDataType = '';
  
  public $endTime;
  protected $errorBreakdownsType = ErrorSummary::class;
  protected $errorBreakdownsDataType = 'array';
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $name;
  protected $notificationConfigType = NotificationConfig::class;
  protected $notificationConfigDataType = '';
  
  public $projectId;
  
  public $startTime;
  
  public $status;
  
  public $transferJobName;
  protected $transferSpecType = TransferSpec::class;
  protected $transferSpecDataType = '';

  
  public function setCounters(TransferCounters $counters)
  {
    $this->counters = $counters;
  }
  
  public function getCounters()
  {
    return $this->counters;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setErrorBreakdowns($errorBreakdowns)
  {
    $this->errorBreakdowns = $errorBreakdowns;
  }
  
  public function getErrorBreakdowns()
  {
    return $this->errorBreakdowns;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationConfig(NotificationConfig $notificationConfig)
  {
    $this->notificationConfig = $notificationConfig;
  }
  
  public function getNotificationConfig()
  {
    return $this->notificationConfig;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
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
  
  public function setTransferJobName($transferJobName)
  {
    $this->transferJobName = $transferJobName;
  }
  
  public function getTransferJobName()
  {
    return $this->transferJobName;
  }
  
  public function setTransferSpec(TransferSpec $transferSpec)
  {
    $this->transferSpec = $transferSpec;
  }
  
  public function getTransferSpec()
  {
    return $this->transferSpec;
  }
}


class_alias(TransferOperation::class, 'Google_Service_Storagetransfer_TransferOperation');
