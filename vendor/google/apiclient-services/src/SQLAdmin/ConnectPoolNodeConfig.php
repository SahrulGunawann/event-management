<?php


namespace Google\Service\SQLAdmin;

class ConnectPoolNodeConfig extends \Google\Collection
{
  protected $collection_key = 'ipAddresses';
  
  public $dnsName;
  protected $dnsNamesType = DnsNameMapping::class;
  protected $dnsNamesDataType = 'array';
  protected $ipAddressesType = IpMapping::class;
  protected $ipAddressesDataType = 'array';
  
  public $name;

  
  public function setDnsName($dnsName)
  {
    $this->dnsName = $dnsName;
  }
  
  public function getDnsName()
  {
    return $this->dnsName;
  }
  
  public function setDnsNames($dnsNames)
  {
    $this->dnsNames = $dnsNames;
  }
  
  public function getDnsNames()
  {
    return $this->dnsNames;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ConnectPoolNodeConfig::class, 'Google_Service_SQLAdmin_ConnectPoolNodeConfig');
