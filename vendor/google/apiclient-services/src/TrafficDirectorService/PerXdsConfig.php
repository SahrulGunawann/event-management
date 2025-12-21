<?php


namespace Google\Service\TrafficDirectorService;

class PerXdsConfig extends \Google\Model
{
  
  public const CLIENT_STATUS_CLIENT_UNKNOWN = 'CLIENT_UNKNOWN';
  
  public const CLIENT_STATUS_CLIENT_REQUESTED = 'CLIENT_REQUESTED';
  
  public const CLIENT_STATUS_CLIENT_ACKED = 'CLIENT_ACKED';
  
  public const CLIENT_STATUS_CLIENT_NACKED = 'CLIENT_NACKED';
  
  public const CLIENT_STATUS_CLIENT_RECEIVED_ERROR = 'CLIENT_RECEIVED_ERROR';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_SYNCED = 'SYNCED';
  
  public const STATUS_NOT_SENT = 'NOT_SENT';
  
  public const STATUS_STALE = 'STALE';
  
  public const STATUS_ERROR = 'ERROR';
  
  public $clientStatus;
  protected $clusterConfigType = ClustersConfigDump::class;
  protected $clusterConfigDataType = '';
  protected $endpointConfigType = EndpointsConfigDump::class;
  protected $endpointConfigDataType = '';
  protected $listenerConfigType = ListenersConfigDump::class;
  protected $listenerConfigDataType = '';
  protected $routeConfigType = RoutesConfigDump::class;
  protected $routeConfigDataType = '';
  protected $scopedRouteConfigType = ScopedRoutesConfigDump::class;
  protected $scopedRouteConfigDataType = '';
  
  public $status;

  
  public function setClientStatus($clientStatus)
  {
    $this->clientStatus = $clientStatus;
  }
  
  public function getClientStatus()
  {
    return $this->clientStatus;
  }
  
  public function setClusterConfig(ClustersConfigDump $clusterConfig)
  {
    $this->clusterConfig = $clusterConfig;
  }
  
  public function getClusterConfig()
  {
    return $this->clusterConfig;
  }
  
  public function setEndpointConfig(EndpointsConfigDump $endpointConfig)
  {
    $this->endpointConfig = $endpointConfig;
  }
  
  public function getEndpointConfig()
  {
    return $this->endpointConfig;
  }
  
  public function setListenerConfig(ListenersConfigDump $listenerConfig)
  {
    $this->listenerConfig = $listenerConfig;
  }
  
  public function getListenerConfig()
  {
    return $this->listenerConfig;
  }
  
  public function setRouteConfig(RoutesConfigDump $routeConfig)
  {
    $this->routeConfig = $routeConfig;
  }
  
  public function getRouteConfig()
  {
    return $this->routeConfig;
  }
  
  public function setScopedRouteConfig(ScopedRoutesConfigDump $scopedRouteConfig)
  {
    $this->scopedRouteConfig = $scopedRouteConfig;
  }
  
  public function getScopedRouteConfig()
  {
    return $this->scopedRouteConfig;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PerXdsConfig::class, 'Google_Service_TrafficDirectorService_PerXdsConfig');
