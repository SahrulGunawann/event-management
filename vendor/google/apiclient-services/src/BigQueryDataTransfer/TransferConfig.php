<?php


namespace Google\Service\BigQueryDataTransfer;

class TransferConfig extends \Google\Model
{
  
  public const MANAGED_TABLE_TYPE_MANAGED_TABLE_TYPE_UNSPECIFIED = 'MANAGED_TABLE_TYPE_UNSPECIFIED';
  
  public const MANAGED_TABLE_TYPE_NATIVE = 'NATIVE';
  
  public const MANAGED_TABLE_TYPE_BIGLAKE = 'BIGLAKE';
  
  public const STATE_TRANSFER_STATE_UNSPECIFIED = 'TRANSFER_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $dataRefreshWindowDays;
  
  public $dataSourceId;
  
  public $datasetRegion;
  
  public $destinationDatasetId;
  
  public $disabled;
  
  public $displayName;
  protected $emailPreferencesType = EmailPreferences::class;
  protected $emailPreferencesDataType = '';
  protected $encryptionConfigurationType = EncryptionConfiguration::class;
  protected $encryptionConfigurationDataType = '';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $managedTableType;
  
  public $name;
  
  public $nextRunTime;
  
  public $notificationPubsubTopic;
  protected $ownerInfoType = UserInfo::class;
  protected $ownerInfoDataType = '';
  
  public $params;
  
  public $schedule;
  protected $scheduleOptionsType = ScheduleOptions::class;
  protected $scheduleOptionsDataType = '';
  protected $scheduleOptionsV2Type = ScheduleOptionsV2::class;
  protected $scheduleOptionsV2DataType = '';
  
  public $state;
  
  public $updateTime;
  
  public $userId;

  
  public function setDataRefreshWindowDays($dataRefreshWindowDays)
  {
    $this->dataRefreshWindowDays = $dataRefreshWindowDays;
  }
  
  public function getDataRefreshWindowDays()
  {
    return $this->dataRefreshWindowDays;
  }
  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setDatasetRegion($datasetRegion)
  {
    $this->datasetRegion = $datasetRegion;
  }
  
  public function getDatasetRegion()
  {
    return $this->datasetRegion;
  }
  
  public function setDestinationDatasetId($destinationDatasetId)
  {
    $this->destinationDatasetId = $destinationDatasetId;
  }
  
  public function getDestinationDatasetId()
  {
    return $this->destinationDatasetId;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmailPreferences(EmailPreferences $emailPreferences)
  {
    $this->emailPreferences = $emailPreferences;
  }
  
  public function getEmailPreferences()
  {
    return $this->emailPreferences;
  }
  
  public function setEncryptionConfiguration(EncryptionConfiguration $encryptionConfiguration)
  {
    $this->encryptionConfiguration = $encryptionConfiguration;
  }
  
  public function getEncryptionConfiguration()
  {
    return $this->encryptionConfiguration;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setManagedTableType($managedTableType)
  {
    $this->managedTableType = $managedTableType;
  }
  
  public function getManagedTableType()
  {
    return $this->managedTableType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextRunTime($nextRunTime)
  {
    $this->nextRunTime = $nextRunTime;
  }
  
  public function getNextRunTime()
  {
    return $this->nextRunTime;
  }
  
  public function setNotificationPubsubTopic($notificationPubsubTopic)
  {
    $this->notificationPubsubTopic = $notificationPubsubTopic;
  }
  
  public function getNotificationPubsubTopic()
  {
    return $this->notificationPubsubTopic;
  }
  
  public function setOwnerInfo(UserInfo $ownerInfo)
  {
    $this->ownerInfo = $ownerInfo;
  }
  
  public function getOwnerInfo()
  {
    return $this->ownerInfo;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setScheduleOptions(ScheduleOptions $scheduleOptions)
  {
    $this->scheduleOptions = $scheduleOptions;
  }
  
  public function getScheduleOptions()
  {
    return $this->scheduleOptions;
  }
  
  public function setScheduleOptionsV2(ScheduleOptionsV2 $scheduleOptionsV2)
  {
    $this->scheduleOptionsV2 = $scheduleOptionsV2;
  }
  
  public function getScheduleOptionsV2()
  {
    return $this->scheduleOptionsV2;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(TransferConfig::class, 'Google_Service_BigQueryDataTransfer_TransferConfig');
