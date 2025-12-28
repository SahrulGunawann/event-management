<?php


namespace Google\Service\TrafficDirectorService;

class DynamicRouteConfig extends \Google\Model
{
  
  public const CLIENT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CLIENT_STATUS_REQUESTED = 'REQUESTED';
  
  public const CLIENT_STATUS_DOES_NOT_EXIST = 'DOES_NOT_EXIST';
  
  public const CLIENT_STATUS_ACKED = 'ACKED';
  
  public const CLIENT_STATUS_NACKED = 'NACKED';
  
  public const CLIENT_STATUS_RECEIVED_ERROR = 'RECEIVED_ERROR';
  
  public const CLIENT_STATUS_TIMEOUT = 'TIMEOUT';
  
  public $clientStatus;
  protected $errorStateType = UpdateFailureState::class;
  protected $errorStateDataType = '';
  
  public $lastUpdated;
  
  public $routeConfig;
  
  public $versionInfo;

  
  public function setClientStatus($clientStatus)
  {
    $this->clientStatus = $clientStatus;
  }
  
  public function getClientStatus()
  {
    return $this->clientStatus;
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
  
  public function setRouteConfig($routeConfig)
  {
    $this->routeConfig = $routeConfig;
  }
  
  public function getRouteConfig()
  {
    return $this->routeConfig;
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


class_alias(DynamicRouteConfig::class, 'Google_Service_TrafficDirectorService_DynamicRouteConfig');
