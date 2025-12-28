<?php


namespace Google\Service\CloudAlloyDBAdmin;

class InstanceUpgradeDetails extends \Google\Model
{
  
  public const INSTANCE_TYPE_INSTANCE_TYPE_UNSPECIFIED = 'INSTANCE_TYPE_UNSPECIFIED';
  
  public const INSTANCE_TYPE_PRIMARY = 'PRIMARY';
  
  public const INSTANCE_TYPE_READ_POOL = 'READ_POOL';
  
  public const INSTANCE_TYPE_SECONDARY = 'SECONDARY';
  
  public const UPGRADE_STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const UPGRADE_STATUS_NOT_STARTED = 'NOT_STARTED';
  
  public const UPGRADE_STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const UPGRADE_STATUS_SUCCESS = 'SUCCESS';
  
  public const UPGRADE_STATUS_FAILED = 'FAILED';
  
  public const UPGRADE_STATUS_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const UPGRADE_STATUS_CANCEL_IN_PROGRESS = 'CANCEL_IN_PROGRESS';
  
  public const UPGRADE_STATUS_CANCELLED = 'CANCELLED';
  
  public $instanceType;
  
  public $name;
  
  public $upgradeStatus;

  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpgradeStatus($upgradeStatus)
  {
    $this->upgradeStatus = $upgradeStatus;
  }
  
  public function getUpgradeStatus()
  {
    return $this->upgradeStatus;
  }
}


class_alias(InstanceUpgradeDetails::class, 'Google_Service_CloudAlloyDBAdmin_InstanceUpgradeDetails');
