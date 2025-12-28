<?php


namespace Google\Service\CloudIot;

class DeviceRegistry extends \Google\Collection
{
  protected $collection_key = 'eventNotificationConfigs';
  protected $credentialsType = RegistryCredential::class;
  protected $credentialsDataType = 'array';
  protected $eventNotificationConfigsType = EventNotificationConfig::class;
  protected $eventNotificationConfigsDataType = 'array';
  protected $httpConfigType = HttpConfig::class;
  protected $httpConfigDataType = '';
  
  public $id;
  
  public $logLevel;
  protected $mqttConfigType = MqttConfig::class;
  protected $mqttConfigDataType = '';
  
  public $name;
  protected $stateNotificationConfigType = StateNotificationConfig::class;
  protected $stateNotificationConfigDataType = '';

  
  public function setCredentials($credentials)
  {
    $this->credentials = $credentials;
  }
  
  public function getCredentials()
  {
    return $this->credentials;
  }
  
  public function setEventNotificationConfigs($eventNotificationConfigs)
  {
    $this->eventNotificationConfigs = $eventNotificationConfigs;
  }
  
  public function getEventNotificationConfigs()
  {
    return $this->eventNotificationConfigs;
  }
  
  public function setHttpConfig(HttpConfig $httpConfig)
  {
    $this->httpConfig = $httpConfig;
  }
  
  public function getHttpConfig()
  {
    return $this->httpConfig;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLogLevel($logLevel)
  {
    $this->logLevel = $logLevel;
  }
  
  public function getLogLevel()
  {
    return $this->logLevel;
  }
  
  public function setMqttConfig(MqttConfig $mqttConfig)
  {
    $this->mqttConfig = $mqttConfig;
  }
  
  public function getMqttConfig()
  {
    return $this->mqttConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStateNotificationConfig(StateNotificationConfig $stateNotificationConfig)
  {
    $this->stateNotificationConfig = $stateNotificationConfig;
  }
  
  public function getStateNotificationConfig()
  {
    return $this->stateNotificationConfig;
  }
}


class_alias(DeviceRegistry::class, 'Google_Service_CloudIot_DeviceRegistry');
