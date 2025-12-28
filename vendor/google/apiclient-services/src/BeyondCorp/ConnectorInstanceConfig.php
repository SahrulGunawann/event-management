<?php


namespace Google\Service\BeyondCorp;

class ConnectorInstanceConfig extends \Google\Model
{
  protected $imageConfigType = ImageConfig::class;
  protected $imageConfigDataType = '';
  
  public $instanceConfig;
  protected $notificationConfigType = NotificationConfig::class;
  protected $notificationConfigDataType = '';
  
  public $sequenceNumber;

  
  public function setImageConfig(ImageConfig $imageConfig)
  {
    $this->imageConfig = $imageConfig;
  }
  
  public function getImageConfig()
  {
    return $this->imageConfig;
  }
  
  public function setInstanceConfig($instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
  
  public function setNotificationConfig(NotificationConfig $notificationConfig)
  {
    $this->notificationConfig = $notificationConfig;
  }
  
  public function getNotificationConfig()
  {
    return $this->notificationConfig;
  }
  
  public function setSequenceNumber($sequenceNumber)
  {
    $this->sequenceNumber = $sequenceNumber;
  }
  
  public function getSequenceNumber()
  {
    return $this->sequenceNumber;
  }
}


class_alias(ConnectorInstanceConfig::class, 'Google_Service_BeyondCorp_ConnectorInstanceConfig');
