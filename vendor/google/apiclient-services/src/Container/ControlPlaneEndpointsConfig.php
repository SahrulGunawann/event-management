<?php


namespace Google\Service\Container;

class ControlPlaneEndpointsConfig extends \Google\Model
{
  protected $dnsEndpointConfigType = DNSEndpointConfig::class;
  protected $dnsEndpointConfigDataType = '';
  protected $ipEndpointsConfigType = IPEndpointsConfig::class;
  protected $ipEndpointsConfigDataType = '';

  
  public function setDnsEndpointConfig(DNSEndpointConfig $dnsEndpointConfig)
  {
    $this->dnsEndpointConfig = $dnsEndpointConfig;
  }
  
  public function getDnsEndpointConfig()
  {
    return $this->dnsEndpointConfig;
  }
  
  public function setIpEndpointsConfig(IPEndpointsConfig $ipEndpointsConfig)
  {
    $this->ipEndpointsConfig = $ipEndpointsConfig;
  }
  
  public function getIpEndpointsConfig()
  {
    return $this->ipEndpointsConfig;
  }
}


class_alias(ControlPlaneEndpointsConfig::class, 'Google_Service_Container_ControlPlaneEndpointsConfig');
