<?php


namespace Google\Service\GKEOnPrem;

class VmwareHostConfig extends \Google\Collection
{
  protected $collection_key = 'ntpServers';
  
  public $dnsSearchDomains;
  
  public $dnsServers;
  
  public $ntpServers;

  
  public function setDnsSearchDomains($dnsSearchDomains)
  {
    $this->dnsSearchDomains = $dnsSearchDomains;
  }
  
  public function getDnsSearchDomains()
  {
    return $this->dnsSearchDomains;
  }
  
  public function setDnsServers($dnsServers)
  {
    $this->dnsServers = $dnsServers;
  }
  
  public function getDnsServers()
  {
    return $this->dnsServers;
  }
  
  public function setNtpServers($ntpServers)
  {
    $this->ntpServers = $ntpServers;
  }
  
  public function getNtpServers()
  {
    return $this->ntpServers;
  }
}


class_alias(VmwareHostConfig::class, 'Google_Service_GKEOnPrem_VmwareHostConfig');
