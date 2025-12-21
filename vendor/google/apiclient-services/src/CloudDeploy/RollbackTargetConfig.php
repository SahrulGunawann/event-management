<?php


namespace Google\Service\CloudDeploy;

class RollbackTargetConfig extends \Google\Model
{
  protected $rolloutType = Rollout::class;
  protected $rolloutDataType = '';
  
  public $startingPhaseId;

  
  public function setRollout(Rollout $rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setStartingPhaseId($startingPhaseId)
  {
    $this->startingPhaseId = $startingPhaseId;
  }
  
  public function getStartingPhaseId()
  {
    return $this->startingPhaseId;
  }
}


class_alias(RollbackTargetConfig::class, 'Google_Service_CloudDeploy_RollbackTargetConfig');
