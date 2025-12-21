<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminSeesawConfig extends \Google\Collection
{
  protected $collection_key = 'vms';
  
  public $enableHa;
  
  public $group;
  protected $ipBlocksType = VmwareIpBlock::class;
  protected $ipBlocksDataType = 'array';
  
  public $masterIp;
  
  public $stackdriverName;
  
  public $vms;

  
  public function setEnableHa($enableHa)
  {
    $this->enableHa = $enableHa;
  }
  
  public function getEnableHa()
  {
    return $this->enableHa;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setIpBlocks($ipBlocks)
  {
    $this->ipBlocks = $ipBlocks;
  }
  
  public function getIpBlocks()
  {
    return $this->ipBlocks;
  }
  
  public function setMasterIp($masterIp)
  {
    $this->masterIp = $masterIp;
  }
  
  public function getMasterIp()
  {
    return $this->masterIp;
  }
  
  public function setStackdriverName($stackdriverName)
  {
    $this->stackdriverName = $stackdriverName;
  }
  
  public function getStackdriverName()
  {
    return $this->stackdriverName;
  }
  
  public function setVms($vms)
  {
    $this->vms = $vms;
  }
  
  public function getVms()
  {
    return $this->vms;
  }
}


class_alias(VmwareAdminSeesawConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminSeesawConfig');
