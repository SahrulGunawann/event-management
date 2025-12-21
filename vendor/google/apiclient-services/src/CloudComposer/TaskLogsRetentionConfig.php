<?php


namespace Google\Service\CloudComposer;

class TaskLogsRetentionConfig extends \Google\Model
{
  
  public const STORAGE_MODE_TASK_LOGS_STORAGE_MODE_UNSPECIFIED = 'TASK_LOGS_STORAGE_MODE_UNSPECIFIED';
  
  public const STORAGE_MODE_CLOUD_LOGGING_AND_CLOUD_STORAGE = 'CLOUD_LOGGING_AND_CLOUD_STORAGE';
  
  public const STORAGE_MODE_CLOUD_LOGGING_ONLY = 'CLOUD_LOGGING_ONLY';
  
  public $storageMode;

  
  public function setStorageMode($storageMode)
  {
    $this->storageMode = $storageMode;
  }
  
  public function getStorageMode()
  {
    return $this->storageMode;
  }
}


class_alias(TaskLogsRetentionConfig::class, 'Google_Service_CloudComposer_TaskLogsRetentionConfig');
