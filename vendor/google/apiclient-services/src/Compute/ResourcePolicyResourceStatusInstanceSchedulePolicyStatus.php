<?php


namespace Google\Service\Compute;

class ResourcePolicyResourceStatusInstanceSchedulePolicyStatus extends \Google\Model
{
  
  public $lastRunStartTime;
  
  public $nextRunStartTime;

  
  public function setLastRunStartTime($lastRunStartTime)
  {
    $this->lastRunStartTime = $lastRunStartTime;
  }
  
  public function getLastRunStartTime()
  {
    return $this->lastRunStartTime;
  }
  
  public function setNextRunStartTime($nextRunStartTime)
  {
    $this->nextRunStartTime = $nextRunStartTime;
  }
  
  public function getNextRunStartTime()
  {
    return $this->nextRunStartTime;
  }
}


class_alias(ResourcePolicyResourceStatusInstanceSchedulePolicyStatus::class, 'Google_Service_Compute_ResourcePolicyResourceStatusInstanceSchedulePolicyStatus');
