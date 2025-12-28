<?php


namespace Google\Service\TrafficDirectorService;

class DynamicEndpointConfig extends \Google\Model
{
  
  public const CLIENT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CLIENT_STATUS_REQUESTED = 'REQUESTED';
  
  public const CLIENT_STATUS_DOES_NOT_EXIST = 'DOES_NOT_EXIST';
  
  public const CLIENT_STATUS_ACKED = 'ACKED';
  
  public const CLIENT_STATUS_NACKED = 'NACKED';
  
  public const CLIENT_STATUS_RECEIVED_ERROR = 'RECEIVED_ERROR';
  
  public const CLIENT_STATUS_TIMEOUT = 'TIMEOUT';
  
  public $clientStatus;
  
  public $endpointConfig;
  protected $errorStateType = UpdateFailureState::class;
  protected $errorStateDataType = '';
  
  public $lastUpdated;
  
  public $versionInfo;

  
  public function setClientStatus($clientStatus)
  {
    $this->clientStatus = $clientStatus;
  }
  
  public function getClientStatus()
  {
    return $this->clientStatus;
  }
  
  public function setEndpointConfig($endpointConfig)
  {
    $this->endpointConfig = $endpointConfig;
  }
  
  public function getEndpointConfig()
  {
    return $this->endpointConfig;
  }
  
  public function setErrorState(UpdateFailureState $errorState)
  {
    $this->errorState = $errorState;
  }
  
  public function getErrorState()
  {
    return $this->errorState;
  }
  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setVersionInfo($versionInfo)
  {
    $this->versionInfo = $versionInfo;
  }
  
  public function getVersionInfo()
  {
    return $this->versionInfo;
  }
}


class_alias(DynamicEndpointConfig::class, 'Google_Service_TrafficDirectorService_DynamicEndpointConfig');
