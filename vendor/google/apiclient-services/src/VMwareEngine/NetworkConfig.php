<?php


namespace Google\Service\VMwareEngine;

class NetworkConfig extends \Google\Model
{
  
  public $dnsServerIp;
  
  public $managementCidr;
  
  public $managementIpAddressLayoutVersion;
  
  public $vmwareEngineNetwork;
  
  public $vmwareEngineNetworkCanonical;

  
  public function setDnsServerIp($dnsServerIp)
  {
    $this->dnsServerIp = $dnsServerIp;
  }
  
  public function getDnsServerIp()
  {
    return $this->dnsServerIp;
  }
  
  public function setManagementCidr($managementCidr)
  {
    $this->managementCidr = $managementCidr;
  }
  
  public function getManagementCidr()
  {
    return $this->managementCidr;
  }
  
  public function setManagementIpAddressLayoutVersion($managementIpAddressLayoutVersion)
  {
    $this->managementIpAddressLayoutVersion = $managementIpAddressLayoutVersion;
  }
  
  public function getManagementIpAddressLayoutVersion()
  {
    return $this->managementIpAddressLayoutVersion;
  }
  
  public function setVmwareEngineNetwork($vmwareEngineNetwork)
  {
    $this->vmwareEngineNetwork = $vmwareEngineNetwork;
  }
  
  public function getVmwareEngineNetwork()
  {
    return $this->vmwareEngineNetwork;
  }
  
  public function setVmwareEngineNetworkCanonical($vmwareEngineNetworkCanonical)
  {
    $this->vmwareEngineNetworkCanonical = $vmwareEngineNetworkCanonical;
  }
  
  public function getVmwareEngineNetworkCanonical()
  {
    return $this->vmwareEngineNetworkCanonical;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_VMwareEngine_NetworkConfig');
