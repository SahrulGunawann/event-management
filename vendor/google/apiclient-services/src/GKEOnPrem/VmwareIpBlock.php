<?php


namespace Google\Service\GKEOnPrem;

class VmwareIpBlock extends \Google\Collection
{
  protected $collection_key = 'ips';
  
  public $gateway;
  protected $ipsType = VmwareHostIp::class;
  protected $ipsDataType = 'array';
  
  public $netmask;

  
  public function setGateway($gateway)
  {
    $this->gateway = $gateway;
  }
  
  public function getGateway()
  {
    return $this->gateway;
  }
  
  public function setIps($ips)
  {
    $this->ips = $ips;
  }
  
  public function getIps()
  {
    return $this->ips;
  }
  
  public function setNetmask($netmask)
  {
    $this->netmask = $netmask;
  }
  
  public function getNetmask()
  {
    return $this->netmask;
  }
}


class_alias(VmwareIpBlock::class, 'Google_Service_GKEOnPrem_VmwareIpBlock');
