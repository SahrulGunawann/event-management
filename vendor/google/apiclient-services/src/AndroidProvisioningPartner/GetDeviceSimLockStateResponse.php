<?php


namespace Google\Service\AndroidProvisioningPartner;

class GetDeviceSimLockStateResponse extends \Google\Model
{
  
  public const SIM_LOCK_STATE_SIM_LOCK_STATE_UNSPECIFIED = 'SIM_LOCK_STATE_UNSPECIFIED';
  
  public const SIM_LOCK_STATE_UNLOCKED = 'UNLOCKED';
  
  public const SIM_LOCK_STATE_LOCKED_TO_PARTNER = 'LOCKED_TO_PARTNER';
  
  public const SIM_LOCK_STATE_LOCKED_TO_OTHER_PARTNER = 'LOCKED_TO_OTHER_PARTNER';
  
  public $simLockState;

  
  public function setSimLockState($simLockState)
  {
    $this->simLockState = $simLockState;
  }
  
  public function getSimLockState()
  {
    return $this->simLockState;
  }
}


class_alias(GetDeviceSimLockStateResponse::class, 'Google_Service_AndroidProvisioningPartner_GetDeviceSimLockStateResponse');
