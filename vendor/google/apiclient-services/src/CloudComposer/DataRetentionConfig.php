<?php


namespace Google\Service\CloudComposer;

class DataRetentionConfig extends \Google\Model
{
  protected $airflowMetadataRetentionConfigType = AirflowMetadataRetentionPolicyConfig::class;
  protected $airflowMetadataRetentionConfigDataType = '';
  protected $taskLogsRetentionConfigType = TaskLogsRetentionConfig::class;
  protected $taskLogsRetentionConfigDataType = '';

  
  public function setAirflowMetadataRetentionConfig(AirflowMetadataRetentionPolicyConfig $airflowMetadataRetentionConfig)
  {
    $this->airflowMetadataRetentionConfig = $airflowMetadataRetentionConfig;
  }
  
  public function getAirflowMetadataRetentionConfig()
  {
    return $this->airflowMetadataRetentionConfig;
  }
  
  public function setTaskLogsRetentionConfig(TaskLogsRetentionConfig $taskLogsRetentionConfig)
  {
    $this->taskLogsRetentionConfig = $taskLogsRetentionConfig;
  }
  
  public function getTaskLogsRetentionConfig()
  {
    return $this->taskLogsRetentionConfig;
  }
}


class_alias(DataRetentionConfig::class, 'Google_Service_CloudComposer_DataRetentionConfig');
