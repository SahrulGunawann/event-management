<?php


namespace Google\Service\DataFusion;

class NetworkConfig extends \Google\Model
{
  
  public const CONNECTION_TYPE_CONNECTION_TYPE_UNSPECIFIED = 'CONNECTION_TYPE_UNSPECIFIED';
  
  public const CONNECTION_TYPE_VPC_PEERING = 'VPC_PEERING';
  
  public const CONNECTION_TYPE_PRIVATE_SERVICE_CONNECT_INTERFACES = 'PRIVATE_SERVICE_CONNECT_INTERFACES';
  
  public $connectionType;
  
  public $ipAllocation;
  
  public $network;
  protected $privateServiceConnectConfigType = PrivateServiceConnectConfig::class;
  protected $privateServiceConnectConfigDataType = '';

  
  public function setConnectionType($connectionType)
  {
    $this->connectionType = $connectionType;
  }
  
  public function getConnectionType()
  {
    return $this->connectionType;
  }
  
  public function setIpAllocation($ipAllocation)
  {
    $this->ipAllocation = $ipAllocation;
  }
  
  public function getIpAllocation()
  {
    return $this->ipAllocation;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPrivateServiceConnectConfig(PrivateServiceConnectConfig $privateServiceConnectConfig)
  {
    $this->privateServiceConnectConfig = $privateServiceConnectConfig;
  }
  
  public function getPrivateServiceConnectConfig()
  {
    return $this->privateServiceConnectConfig;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_DataFusion_NetworkConfig');
