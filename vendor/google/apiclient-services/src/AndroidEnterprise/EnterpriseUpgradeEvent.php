<?php


namespace Google\Service\AndroidEnterprise;

class EnterpriseUpgradeEvent extends \Google\Model
{
  
  public const UPGRADE_STATE_upgradeStateUnspecified = 'upgradeStateUnspecified';
  
  public const UPGRADE_STATE_upgradeStateSucceeded = 'upgradeStateSucceeded';
  
  public $upgradeState;

  
  public function setUpgradeState($upgradeState)
  {
    $this->upgradeState = $upgradeState;
  }
  
  public function getUpgradeState()
  {
    return $this->upgradeState;
  }
}


class_alias(EnterpriseUpgradeEvent::class, 'Google_Service_AndroidEnterprise_EnterpriseUpgradeEvent');
