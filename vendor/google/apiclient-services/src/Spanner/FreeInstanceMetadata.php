<?php


namespace Google\Service\Spanner;

class FreeInstanceMetadata extends \Google\Model
{
  
  public const EXPIRE_BEHAVIOR_EXPIRE_BEHAVIOR_UNSPECIFIED = 'EXPIRE_BEHAVIOR_UNSPECIFIED';
  
  public const EXPIRE_BEHAVIOR_FREE_TO_PROVISIONED = 'FREE_TO_PROVISIONED';
  
  public const EXPIRE_BEHAVIOR_REMOVE_AFTER_GRACE_PERIOD = 'REMOVE_AFTER_GRACE_PERIOD';
  
  public $expireBehavior;
  
  public $expireTime;
  
  public $upgradeTime;

  
  public function setExpireBehavior($expireBehavior)
  {
    $this->expireBehavior = $expireBehavior;
  }
  
  public function getExpireBehavior()
  {
    return $this->expireBehavior;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setUpgradeTime($upgradeTime)
  {
    $this->upgradeTime = $upgradeTime;
  }
  
  public function getUpgradeTime()
  {
    return $this->upgradeTime;
  }
}


class_alias(FreeInstanceMetadata::class, 'Google_Service_Spanner_FreeInstanceMetadata');
