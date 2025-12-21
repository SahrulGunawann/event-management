<?php


namespace Google\Service\CloudHealthcare;

class DicomStore extends \Google\Collection
{
  protected $collection_key = 'streamConfigs';
  
  public $labels;
  
  public $name;
  protected $notificationConfigType = NotificationConfig::class;
  protected $notificationConfigDataType = '';
  protected $notificationConfigsType = DicomNotificationConfig::class;
  protected $notificationConfigsDataType = 'array';
  protected $streamConfigsType = GoogleCloudHealthcareV1DicomStreamConfig::class;
  protected $streamConfigsDataType = 'array';

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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
  
  public function setNotificationConfigs($notificationConfigs)
  {
    $this->notificationConfigs = $notificationConfigs;
  }
  
  public function getNotificationConfigs()
  {
    return $this->notificationConfigs;
  }
  
  public function setStreamConfigs($streamConfigs)
  {
    $this->streamConfigs = $streamConfigs;
  }
  
  public function getStreamConfigs()
  {
    return $this->streamConfigs;
  }
}


class_alias(DicomStore::class, 'Google_Service_CloudHealthcare_DicomStore');
