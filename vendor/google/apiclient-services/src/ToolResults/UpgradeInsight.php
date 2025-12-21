<?php


namespace Google\Service\ToolResults;

class UpgradeInsight extends \Google\Model
{
  
  public $packageName;
  
  public $upgradeToVersion;

  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setUpgradeToVersion($upgradeToVersion)
  {
    $this->upgradeToVersion = $upgradeToVersion;
  }
  
  public function getUpgradeToVersion()
  {
    return $this->upgradeToVersion;
  }
}


class_alias(UpgradeInsight::class, 'Google_Service_ToolResults_UpgradeInsight');
