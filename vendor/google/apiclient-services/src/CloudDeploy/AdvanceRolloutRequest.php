<?php


namespace Google\Service\CloudDeploy;

class AdvanceRolloutRequest extends \Google\Collection
{
  protected $collection_key = 'overrideDeployPolicy';
  
  public $overrideDeployPolicy;
  
  public $phaseId;

  
  public function setOverrideDeployPolicy($overrideDeployPolicy)
  {
    $this->overrideDeployPolicy = $overrideDeployPolicy;
  }
  
  public function getOverrideDeployPolicy()
  {
    return $this->overrideDeployPolicy;
  }
  
  public function setPhaseId($phaseId)
  {
    $this->phaseId = $phaseId;
  }
  
  public function getPhaseId()
  {
    return $this->phaseId;
  }
}


class_alias(AdvanceRolloutRequest::class, 'Google_Service_CloudDeploy_AdvanceRolloutRequest');
