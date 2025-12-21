<?php


namespace Google\Service\Storagetransfer;

class TransferJob extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_DISABLED = 'DISABLED';
  
  public const STATUS_DELETED = 'DELETED';
  
  public $creationTime;
  
  public $deletionTime;
  
  public $description;
  protected $eventStreamType = EventStream::class;
  protected $eventStreamDataType = '';
  
  public $lastModificationTime;
  
  public $latestOperationName;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $name;
  protected $notificationConfigType = NotificationConfig::class;
  protected $notificationConfigDataType = '';
  
  public $projectId;
  protected $replicationSpecType = ReplicationSpec::class;
  protected $replicationSpecDataType = '';
  protected $scheduleType = Schedule::class;
  protected $scheduleDataType = '';
  
  public $serviceAccount;
  
  public $status;
  protected $transferSpecType = TransferSpec::class;
  protected $transferSpecDataType = '';

  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDeletionTime($deletionTime)
  {
    $this->deletionTime = $deletionTime;
  }
  
  public function getDeletionTime()
  {
    return $this->deletionTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEventStream(EventStream $eventStream)
  {
    $this->eventStream = $eventStream;
  }
  
  public function getEventStream()
  {
    return $this->eventStream;
  }
  
  public function setLastModificationTime($lastModificationTime)
  {
    $this->lastModificationTime = $lastModificationTime;
  }
  
  public function getLastModificationTime()
  {
    return $this->lastModificationTime;
  }
  
  public function setLatestOperationName($latestOperationName)
  {
    $this->latestOperationName = $latestOperationName;
  }
  
  public function getLatestOperationName()
  {
    return $this->latestOperationName;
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
  
  public function setReplicationSpec(ReplicationSpec $replicationSpec)
  {
    $this->replicationSpec = $replicationSpec;
  }
  
  public function getReplicationSpec()
  {
    return $this->replicationSpec;
  }
  
  public function setSchedule(Schedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(TransferJob::class, 'Google_Service_Storagetransfer_TransferJob');
