<?php


namespace Google\Service\SecurityCommandCenter;

class NotificationConfig extends \Google\Model
{
  
  public $description;
  
  public $name;
  
  public $pubsubTopic;
  
  public $serviceAccount;
  protected $streamingConfigType = StreamingConfig::class;
  protected $streamingConfigDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStreamingConfig(StreamingConfig $streamingConfig)
  {
    $this->streamingConfig = $streamingConfig;
  }
  
  public function getStreamingConfig()
  {
    return $this->streamingConfig;
  }
}


class_alias(NotificationConfig::class, 'Google_Service_SecurityCommandCenter_NotificationConfig');
