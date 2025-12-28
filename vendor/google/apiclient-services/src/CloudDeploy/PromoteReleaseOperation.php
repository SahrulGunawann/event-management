<?php


namespace Google\Service\CloudDeploy;

class PromoteReleaseOperation extends \Google\Model
{
  
  public $phase;
  
  public $rollout;
  
  public $targetId;
  
  public $wait;

  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setRollout($rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setWait($wait)
  {
    $this->wait = $wait;
  }
  
  public function getWait()
  {
    return $this->wait;
  }
}


class_alias(PromoteReleaseOperation::class, 'Google_Service_CloudDeploy_PromoteReleaseOperation');
