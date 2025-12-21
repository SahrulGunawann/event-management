<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeUpgradeStatus extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_INELIGIBLE = 'INELIGIBLE';
  
  public const CODE_PENDING = 'PENDING';
  
  public const CODE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const CODE_SOAKING = 'SOAKING';
  
  public const CODE_FORCED_SOAKING = 'FORCED_SOAKING';
  
  public const CODE_COMPLETE = 'COMPLETE';
  
  public $code;
  
  public $reason;
  
  public $updateTime;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ClusterUpgradeUpgradeStatus::class, 'Google_Service_GKEHub_ClusterUpgradeUpgradeStatus');
