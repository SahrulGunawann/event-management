<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeGKEUpgradeFeatureCondition extends \Google\Model
{
  
  public $reason;
  
  public $status;
  
  public $type;
  
  public $updateTime;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(ClusterUpgradeGKEUpgradeFeatureCondition::class, 'Google_Service_GKEHub_ClusterUpgradeGKEUpgradeFeatureCondition');
