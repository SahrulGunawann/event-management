<?php


namespace Google\Service\ServiceNetworking;

class DnsZone extends \Google\Model
{
  
  public $dnsSuffix;
  
  public $name;

  
  public function setDnsSuffix($dnsSuffix)
  {
    $this->dnsSuffix = $dnsSuffix;
  }
  
  public function getDnsSuffix()
  {
    return $this->dnsSuffix;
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


class_alias(DnsZone::class, 'Google_Service_ServiceNetworking_DnsZone');
