<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaAppConnectorInstanceConfig extends \Google\Model
{
  protected $imageConfigType = GoogleCloudBeyondcorpAppconnectorsV1alphaImageConfig::class;
  protected $imageConfigDataType = '';
  
  public $instanceConfig;
  protected $notificationConfigType = GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfig::class;
  protected $notificationConfigDataType = '';
  
  public $sequenceNumber;

  
  public function setImageConfig(GoogleCloudBeyondcorpAppconnectorsV1alphaImageConfig $imageConfig)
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
  
  public function setNotificationConfig(GoogleCloudBeyondcorpAppconnectorsV1alphaNotificationConfig $notificationConfig)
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


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaAppConnectorInstanceConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaAppConnectorInstanceConfig');
