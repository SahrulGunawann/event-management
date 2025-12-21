<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminF5BigIpConfig extends \Google\Model
{
  
  public $address;
  
  public $partition;
  
  public $snatPool;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
  
  public function setSnatPool($snatPool)
  {
    $this->snatPool = $snatPool;
  }
  
  public function getSnatPool()
  {
    return $this->snatPool;
  }
}


class_alias(VmwareAdminF5BigIpConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminF5BigIpConfig');
