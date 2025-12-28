<?php


namespace Google\Service\CloudIot;

class Device extends \Google\Collection
{
  protected $collection_key = 'credentials';
  
  public $blocked;
  protected $configType = DeviceConfig::class;
  protected $configDataType = '';
  protected $credentialsType = DeviceCredential::class;
  protected $credentialsDataType = 'array';
  protected $gatewayConfigType = GatewayConfig::class;
  protected $gatewayConfigDataType = '';
  
  public $id;
  
  public $lastConfigAckTime;
  
  public $lastConfigSendTime;
  protected $lastErrorStatusType = Status::class;
  protected $lastErrorStatusDataType = '';
  
  public $lastErrorTime;
  
  public $lastEventTime;
  
  public $lastHeartbeatTime;
  
  public $lastStateTime;
  
  public $logLevel;
  
  public $metadata;
  
  public $name;
  
  public $numId;
  protected $stateType = DeviceState::class;
  protected $stateDataType = '';

  
  public function setBlocked($blocked)
  {
    $this->blocked = $blocked;
  }
  
  public function getBlocked()
  {
    return $this->blocked;
  }
  
  public function setConfig(DeviceConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCredentials($credentials)
  {
    $this->credentials = $credentials;
  }
  
  public function getCredentials()
  {
    return $this->credentials;
  }
  
  public function setGatewayConfig(GatewayConfig $gatewayConfig)
  {
    $this->gatewayConfig = $gatewayConfig;
  }
  
  public function getGatewayConfig()
  {
    return $this->gatewayConfig;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLastConfigAckTime($lastConfigAckTime)
  {
    $this->lastConfigAckTime = $lastConfigAckTime;
  }
  
  public function getLastConfigAckTime()
  {
    return $this->lastConfigAckTime;
  }
  
  public function setLastConfigSendTime($lastConfigSendTime)
  {
    $this->lastConfigSendTime = $lastConfigSendTime;
  }
  
  public function getLastConfigSendTime()
  {
    return $this->lastConfigSendTime;
  }
  
  public function setLastErrorStatus(Status $lastErrorStatus)
  {
    $this->lastErrorStatus = $lastErrorStatus;
  }
  
  public function getLastErrorStatus()
  {
    return $this->lastErrorStatus;
  }
  
  public function setLastErrorTime($lastErrorTime)
  {
    $this->lastErrorTime = $lastErrorTime;
  }
  
  public function getLastErrorTime()
  {
    return $this->lastErrorTime;
  }
  
  public function setLastEventTime($lastEventTime)
  {
    $this->lastEventTime = $lastEventTime;
  }
  
  public function getLastEventTime()
  {
    return $this->lastEventTime;
  }
  
  public function setLastHeartbeatTime($lastHeartbeatTime)
  {
    $this->lastHeartbeatTime = $lastHeartbeatTime;
  }
  
  public function getLastHeartbeatTime()
  {
    return $this->lastHeartbeatTime;
  }
  
  public function setLastStateTime($lastStateTime)
  {
    $this->lastStateTime = $lastStateTime;
  }
  
  public function getLastStateTime()
  {
    return $this->lastStateTime;
  }
  
  public function setLogLevel($logLevel)
  {
    $this->logLevel = $logLevel;
  }
  
  public function getLogLevel()
  {
    return $this->logLevel;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumId($numId)
  {
    $this->numId = $numId;
  }
  
  public function getNumId()
  {
    return $this->numId;
  }
  
  public function setState(DeviceState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Device::class, 'Google_Service_CloudIot_Device');
