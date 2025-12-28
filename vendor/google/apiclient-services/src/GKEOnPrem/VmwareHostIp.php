<?php


namespace Google\Service\GKEOnPrem;

class VmwareHostIp extends \Google\Model
{
  
  public $hostname;
  
  public $ip;

  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setIp($ip)
  {
    $this->ip = $ip;
  }
  
  public function getIp()
  {
    return $this->ip;
  }
}


class_alias(VmwareHostIp::class, 'Google_Service_GKEOnPrem_VmwareHostIp');
