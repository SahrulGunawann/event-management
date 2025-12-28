<?php


namespace Google\Service\CloudFilestore;

class NetworkConfig extends \Google\Collection
{
  
  public const CONNECT_MODE_CONNECT_MODE_UNSPECIFIED = 'CONNECT_MODE_UNSPECIFIED';
  
  public const CONNECT_MODE_DIRECT_PEERING = 'DIRECT_PEERING';
  
  public const CONNECT_MODE_PRIVATE_SERVICE_ACCESS = 'PRIVATE_SERVICE_ACCESS';
  
  public const CONNECT_MODE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  protected $collection_key = 'modes';
  
  public $connectMode;
  
  public $ipAddresses;
  
  public $modes;
  
  public $network;
  protected $pscConfigType = PscConfig::class;
  protected $pscConfigDataType = '';
  
  public $reservedIpRange;

  
  public function setConnectMode($connectMode)
  {
    $this->connectMode = $connectMode;
  }
  
  public function getConnectMode()
  {
    return $this->connectMode;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setModes($modes)
  {
    $this->modes = $modes;
  }
  
  public function getModes()
  {
    return $this->modes;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPscConfig(PscConfig $pscConfig)
  {
    $this->pscConfig = $pscConfig;
  }
  
  public function getPscConfig()
  {
    return $this->pscConfig;
  }
  
  public function setReservedIpRange($reservedIpRange)
  {
    $this->reservedIpRange = $reservedIpRange;
  }
  
  public function getReservedIpRange()
  {
    return $this->reservedIpRange;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_CloudFilestore_NetworkConfig');
