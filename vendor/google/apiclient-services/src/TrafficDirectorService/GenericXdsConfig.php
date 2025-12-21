<?php


namespace Google\Service\TrafficDirectorService;

class GenericXdsConfig extends \Google\Model
{
  
  public const CLIENT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CLIENT_STATUS_REQUESTED = 'REQUESTED';
  
  public const CLIENT_STATUS_DOES_NOT_EXIST = 'DOES_NOT_EXIST';
  
  public const CLIENT_STATUS_ACKED = 'ACKED';
  
  public const CLIENT_STATUS_NACKED = 'NACKED';
  
  public const CLIENT_STATUS_RECEIVED_ERROR = 'RECEIVED_ERROR';
  
  public const CLIENT_STATUS_TIMEOUT = 'TIMEOUT';
  
  public const CONFIG_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CONFIG_STATUS_SYNCED = 'SYNCED';
  
  public const CONFIG_STATUS_NOT_SENT = 'NOT_SENT';
  
  public const CONFIG_STATUS_STALE = 'STALE';
  
  public const CONFIG_STATUS_ERROR = 'ERROR';
  
  public $clientStatus;
  
  public $configStatus;
  protected $errorStateType = UpdateFailureState::class;
  protected $errorStateDataType = '';
  
  public $isStaticResource;
  
  public $lastUpdated;
  
  public $name;
  
  public $typeUrl;
  
  public $versionInfo;
  
  public $xdsConfig;

  
  public function setClientStatus($clientStatus)
  {
    $this->clientStatus = $clientStatus;
  }
  
  public function getClientStatus()
  {
    return $this->clientStatus;
  }
  
  public function setConfigStatus($configStatus)
  {
    $this->configStatus = $configStatus;
  }
  
  public function getConfigStatus()
  {
    return $this->configStatus;
  }
  
  public function setErrorState(UpdateFailureState $errorState)
  {
    $this->errorState = $errorState;
  }
  
  public function getErrorState()
  {
    return $this->errorState;
  }
  
  public function setIsStaticResource($isStaticResource)
  {
    $this->isStaticResource = $isStaticResource;
  }
  
  public function getIsStaticResource()
  {
    return $this->isStaticResource;
  }
  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTypeUrl($typeUrl)
  {
    $this->typeUrl = $typeUrl;
  }
  
  public function getTypeUrl()
  {
    return $this->typeUrl;
  }
  
  public function setVersionInfo($versionInfo)
  {
    $this->versionInfo = $versionInfo;
  }
  
  public function getVersionInfo()
  {
    return $this->versionInfo;
  }
  
  public function setXdsConfig($xdsConfig)
  {
    $this->xdsConfig = $xdsConfig;
  }
  
  public function getXdsConfig()
  {
    return $this->xdsConfig;
  }
}


class_alias(GenericXdsConfig::class, 'Google_Service_TrafficDirectorService_GenericXdsConfig');
