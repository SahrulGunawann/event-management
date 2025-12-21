<?php


namespace Google\Service\AndroidEnterprise;

class AutoInstallConstraint extends \Google\Model
{
  public const CHARGING_STATE_CONSTRAINT_chargingStateConstraintUnspecified = 'chargingStateConstraintUnspecified';
  
  public const CHARGING_STATE_CONSTRAINT_chargingNotRequired = 'chargingNotRequired';
  
  public const CHARGING_STATE_CONSTRAINT_chargingRequired = 'chargingRequired';
  public const DEVICE_IDLE_STATE_CONSTRAINT_deviceIdleStateConstraintUnspecified = 'deviceIdleStateConstraintUnspecified';
  
  public const DEVICE_IDLE_STATE_CONSTRAINT_deviceIdleNotRequired = 'deviceIdleNotRequired';
  
  public const DEVICE_IDLE_STATE_CONSTRAINT_deviceIdleRequired = 'deviceIdleRequired';
  public const NETWORK_TYPE_CONSTRAINT_networkTypeConstraintUnspecified = 'networkTypeConstraintUnspecified';
  
  public const NETWORK_TYPE_CONSTRAINT_anyNetwork = 'anyNetwork';
  
  public const NETWORK_TYPE_CONSTRAINT_unmeteredNetwork = 'unmeteredNetwork';
  
  public $chargingStateConstraint;
  
  public $deviceIdleStateConstraint;
  
  public $networkTypeConstraint;

  
  public function setChargingStateConstraint($chargingStateConstraint)
  {
    $this->chargingStateConstraint = $chargingStateConstraint;
  }
  
  public function getChargingStateConstraint()
  {
    return $this->chargingStateConstraint;
  }
  
  public function setDeviceIdleStateConstraint($deviceIdleStateConstraint)
  {
    $this->deviceIdleStateConstraint = $deviceIdleStateConstraint;
  }
  
  public function getDeviceIdleStateConstraint()
  {
    return $this->deviceIdleStateConstraint;
  }
  
  public function setNetworkTypeConstraint($networkTypeConstraint)
  {
    $this->networkTypeConstraint = $networkTypeConstraint;
  }
  
  public function getNetworkTypeConstraint()
  {
    return $this->networkTypeConstraint;
  }
}


class_alias(AutoInstallConstraint::class, 'Google_Service_AndroidEnterprise_AutoInstallConstraint');
