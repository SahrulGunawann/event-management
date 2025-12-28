<?php


namespace Google\Service\Container;

class NodeManagement extends \Google\Model
{
  
  public $autoRepair;
  
  public $autoUpgrade;
  protected $upgradeOptionsType = AutoUpgradeOptions::class;
  protected $upgradeOptionsDataType = '';

  
  public function setAutoRepair($autoRepair)
  {
    $this->autoRepair = $autoRepair;
  }
  
  public function getAutoRepair()
  {
    return $this->autoRepair;
  }
  
  public function setAutoUpgrade($autoUpgrade)
  {
    $this->autoUpgrade = $autoUpgrade;
  }
  
  public function getAutoUpgrade()
  {
    return $this->autoUpgrade;
  }
  
  public function setUpgradeOptions(AutoUpgradeOptions $upgradeOptions)
  {
    $this->upgradeOptions = $upgradeOptions;
  }
  
  public function getUpgradeOptions()
  {
    return $this->upgradeOptions;
  }
}


class_alias(NodeManagement::class, 'Google_Service_Container_NodeManagement');
