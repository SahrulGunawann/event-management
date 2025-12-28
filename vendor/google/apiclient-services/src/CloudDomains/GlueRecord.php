<?php


namespace Google\Service\CloudDomains;

class GlueRecord extends \Google\Collection
{
  protected $collection_key = 'ipv6Addresses';
  
  public $hostName;
  
  public $ipv4Addresses;
  
  public $ipv6Addresses;

  
  public function setHostName($hostName)
  {
    $this->hostName = $hostName;
  }
  
  public function getHostName()
  {
    return $this->hostName;
  }
  
  public function setIpv4Addresses($ipv4Addresses)
  {
    $this->ipv4Addresses = $ipv4Addresses;
  }
  
  public function getIpv4Addresses()
  {
    return $this->ipv4Addresses;
  }
  
  public function setIpv6Addresses($ipv6Addresses)
  {
    $this->ipv6Addresses = $ipv6Addresses;
  }
  
  public function getIpv6Addresses()
  {
    return $this->ipv6Addresses;
  }
}


class_alias(GlueRecord::class, 'Google_Service_CloudDomains_GlueRecord');
