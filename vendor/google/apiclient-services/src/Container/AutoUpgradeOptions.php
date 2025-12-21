<?php


namespace Google\Service\Container;

class AutoUpgradeOptions extends \Google\Model
{
  
  public $autoUpgradeStartTime;
  
  public $description;

  
  public function setAutoUpgradeStartTime($autoUpgradeStartTime)
  {
    $this->autoUpgradeStartTime = $autoUpgradeStartTime;
  }
  
  public function getAutoUpgradeStartTime()
  {
    return $this->autoUpgradeStartTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(AutoUpgradeOptions::class, 'Google_Service_Container_AutoUpgradeOptions');
