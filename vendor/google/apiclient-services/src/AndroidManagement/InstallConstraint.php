<?php


namespace Google\Service\AndroidManagement;

class InstallConstraint extends \Google\Model
{
  
  public const CHARGING_CONSTRAINT_CHARGING_CONSTRAINT_UNSPECIFIED = 'CHARGING_CONSTRAINT_UNSPECIFIED';
  
  public const CHARGING_CONSTRAINT_CHARGING_NOT_REQUIRED = 'CHARGING_NOT_REQUIRED';
  
  public const CHARGING_CONSTRAINT_INSTALL_ONLY_WHEN_CHARGING = 'INSTALL_ONLY_WHEN_CHARGING';
  
  public const DEVICE_IDLE_CONSTRAINT_DEVICE_IDLE_CONSTRAINT_UNSPECIFIED = 'DEVICE_IDLE_CONSTRAINT_UNSPECIFIED';
  
  public const DEVICE_IDLE_CONSTRAINT_DEVICE_IDLE_NOT_REQUIRED = 'DEVICE_IDLE_NOT_REQUIRED';
  
  public const DEVICE_IDLE_CONSTRAINT_INSTALL_ONLY_WHEN_DEVICE_IDLE = 'INSTALL_ONLY_WHEN_DEVICE_IDLE';
  
  public const NETWORK_TYPE_CONSTRAINT_NETWORK_TYPE_CONSTRAINT_UNSPECIFIED = 'NETWORK_TYPE_CONSTRAINT_UNSPECIFIED';
  
  public const NETWORK_TYPE_CONSTRAINT_INSTALL_ON_ANY_NETWORK = 'INSTALL_ON_ANY_NETWORK';
  
  public const NETWORK_TYPE_CONSTRAINT_INSTALL_ONLY_ON_UNMETERED_NETWORK = 'INSTALL_ONLY_ON_UNMETERED_NETWORK';
  
  public $chargingConstraint;
  
  public $deviceIdleConstraint;
  
  public $networkTypeConstraint;

  
  public function setChargingConstraint($chargingConstraint)
  {
    $this->chargingConstraint = $chargingConstraint;
  }
  
  public function getChargingConstraint()
  {
    return $this->chargingConstraint;
  }
  
  public function setDeviceIdleConstraint($deviceIdleConstraint)
  {
    $this->deviceIdleConstraint = $deviceIdleConstraint;
  }
  
  public function getDeviceIdleConstraint()
  {
    return $this->deviceIdleConstraint;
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


class_alias(InstallConstraint::class, 'Google_Service_AndroidManagement_InstallConstraint');
