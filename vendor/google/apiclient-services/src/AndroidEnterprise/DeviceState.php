<?php


namespace Google\Service\AndroidEnterprise;

class DeviceState extends \Google\Model
{
  public const ACCOUNT_STATE_enabled = 'enabled';
  public const ACCOUNT_STATE_disabled = 'disabled';
  
  public $accountState;

  
  public function setAccountState($accountState)
  {
    $this->accountState = $accountState;
  }
  
  public function getAccountState()
  {
    return $this->accountState;
  }
}


class_alias(DeviceState::class, 'Google_Service_AndroidEnterprise_DeviceState');
