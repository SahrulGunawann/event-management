<?php


namespace Google\Service\AIPlatformNotebooks;

class CheckInstanceUpgradabilityResponse extends \Google\Model
{
  
  public $upgradeImage;
  
  public $upgradeInfo;
  
  public $upgradeVersion;
  
  public $upgradeable;

  
  public function setUpgradeImage($upgradeImage)
  {
    $this->upgradeImage = $upgradeImage;
  }
  
  public function getUpgradeImage()
  {
    return $this->upgradeImage;
  }
  
  public function setUpgradeInfo($upgradeInfo)
  {
    $this->upgradeInfo = $upgradeInfo;
  }
  
  public function getUpgradeInfo()
  {
    return $this->upgradeInfo;
  }
  
  public function setUpgradeVersion($upgradeVersion)
  {
    $this->upgradeVersion = $upgradeVersion;
  }
  
  public function getUpgradeVersion()
  {
    return $this->upgradeVersion;
  }
  
  public function setUpgradeable($upgradeable)
  {
    $this->upgradeable = $upgradeable;
  }
  
  public function getUpgradeable()
  {
    return $this->upgradeable;
  }
}


class_alias(CheckInstanceUpgradabilityResponse::class, 'Google_Service_AIPlatformNotebooks_CheckInstanceUpgradabilityResponse');
