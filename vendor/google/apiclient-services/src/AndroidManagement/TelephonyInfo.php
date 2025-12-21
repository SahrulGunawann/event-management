<?php


namespace Google\Service\AndroidManagement;

class TelephonyInfo extends \Google\Model
{
  
  public const ACTIVATION_STATE_ACTIVATION_STATE_UNSPECIFIED = 'ACTIVATION_STATE_UNSPECIFIED';
  
  public const ACTIVATION_STATE_ACTIVATED = 'ACTIVATED';
  
  public const ACTIVATION_STATE_NOT_ACTIVATED = 'NOT_ACTIVATED';
  
  public const CONFIG_MODE_CONFIG_MODE_UNSPECIFIED = 'CONFIG_MODE_UNSPECIFIED';
  
  public const CONFIG_MODE_ADMIN_CONFIGURED = 'ADMIN_CONFIGURED';
  
  public const CONFIG_MODE_USER_CONFIGURED = 'USER_CONFIGURED';
  
  public $activationState;
  
  public $carrierName;
  
  public $configMode;
  
  public $iccId;
  
  public $phoneNumber;

  
  public function setActivationState($activationState)
  {
    $this->activationState = $activationState;
  }
  
  public function getActivationState()
  {
    return $this->activationState;
  }
  
  public function setCarrierName($carrierName)
  {
    $this->carrierName = $carrierName;
  }
  
  public function getCarrierName()
  {
    return $this->carrierName;
  }
  
  public function setConfigMode($configMode)
  {
    $this->configMode = $configMode;
  }
  
  public function getConfigMode()
  {
    return $this->configMode;
  }
  
  public function setIccId($iccId)
  {
    $this->iccId = $iccId;
  }
  
  public function getIccId()
  {
    return $this->iccId;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
}


class_alias(TelephonyInfo::class, 'Google_Service_AndroidManagement_TelephonyInfo');
