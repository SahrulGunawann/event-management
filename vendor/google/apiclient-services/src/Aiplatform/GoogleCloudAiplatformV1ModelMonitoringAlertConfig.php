<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringAlertConfig extends \Google\Collection
{
  protected $collection_key = 'notificationChannels';
  protected $emailAlertConfigType = GoogleCloudAiplatformV1ModelMonitoringAlertConfigEmailAlertConfig::class;
  protected $emailAlertConfigDataType = '';
  
  public $enableLogging;
  
  public $notificationChannels;

  
  public function setEmailAlertConfig(GoogleCloudAiplatformV1ModelMonitoringAlertConfigEmailAlertConfig $emailAlertConfig)
  {
    $this->emailAlertConfig = $emailAlertConfig;
  }
  
  public function getEmailAlertConfig()
  {
    return $this->emailAlertConfig;
  }
  
  public function setEnableLogging($enableLogging)
  {
    $this->enableLogging = $enableLogging;
  }
  
  public function getEnableLogging()
  {
    return $this->enableLogging;
  }
  
  public function setNotificationChannels($notificationChannels)
  {
    $this->notificationChannels = $notificationChannels;
  }
  
  public function getNotificationChannels()
  {
    return $this->notificationChannels;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringAlertConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringAlertConfig');
