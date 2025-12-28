<?php


namespace Google\Service\CloudDeploy;

class AdvanceChildRolloutJobRun extends \Google\Model
{
  
  public $rollout;
  
  public $rolloutPhaseId;

  
  public function setRollout($rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setRolloutPhaseId($rolloutPhaseId)
  {
    $this->rolloutPhaseId = $rolloutPhaseId;
  }
  
  public function getRolloutPhaseId()
  {
    return $this->rolloutPhaseId;
  }
}


class_alias(AdvanceChildRolloutJobRun::class, 'Google_Service_CloudDeploy_AdvanceChildRolloutJobRun');
