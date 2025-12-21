<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeIgnoredMembership extends \Google\Model
{
  
  public $ignoredTime;
  
  public $reason;

  
  public function setIgnoredTime($ignoredTime)
  {
    $this->ignoredTime = $ignoredTime;
  }
  
  public function getIgnoredTime()
  {
    return $this->ignoredTime;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(ClusterUpgradeIgnoredMembership::class, 'Google_Service_GKEHub_ClusterUpgradeIgnoredMembership');
