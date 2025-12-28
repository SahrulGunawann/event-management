<?php


namespace Google\Service\Networkconnectivity;

class AutomatedDnsCreationSpec extends \Google\Model
{
  
  public $dnsSuffix;
  
  public $hostname;
  
  public $ttl;

  
  public function setDnsSuffix($dnsSuffix)
  {
    $this->dnsSuffix = $dnsSuffix;
  }
  
  public function getDnsSuffix()
  {
    return $this->dnsSuffix;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(AutomatedDnsCreationSpec::class, 'Google_Service_Networkconnectivity_AutomatedDnsCreationSpec');
