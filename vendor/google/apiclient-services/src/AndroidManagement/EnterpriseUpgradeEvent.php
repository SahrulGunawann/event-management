<?php


namespace Google\Service\AndroidManagement;

class EnterpriseUpgradeEvent extends \Google\Model
{
  
  public const UPGRADE_STATE_UPGRADE_STATE_UNSPECIFIED = 'UPGRADE_STATE_UNSPECIFIED';
  
  public const UPGRADE_STATE_UPGRADE_STATE_SUCCEEDED = 'UPGRADE_STATE_SUCCEEDED';
  
  public $enterprise;
  
  public $upgradeState;

  
  public function setEnterprise($enterprise)
  {
    $this->enterprise = $enterprise;
  }
  
  public function getEnterprise()
  {
    return $this->enterprise;
  }
  
  public function setUpgradeState($upgradeState)
  {
    $this->upgradeState = $upgradeState;
  }
  
  public function getUpgradeState()
  {
    return $this->upgradeState;
  }
}


class_alias(EnterpriseUpgradeEvent::class, 'Google_Service_AndroidManagement_EnterpriseUpgradeEvent');
