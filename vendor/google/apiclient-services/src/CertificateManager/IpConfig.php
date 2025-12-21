<?php


namespace Google\Service\CertificateManager;

class IpConfig extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $ipAddress;
  
  public $ports;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
}


class_alias(IpConfig::class, 'Google_Service_CertificateManager_IpConfig');
