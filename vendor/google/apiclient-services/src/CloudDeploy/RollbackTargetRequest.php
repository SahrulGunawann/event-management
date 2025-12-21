<?php


namespace Google\Service\CloudDeploy;

class RollbackTargetRequest extends \Google\Collection
{
  protected $collection_key = 'overrideDeployPolicy';
  
  public $overrideDeployPolicy;
  
  public $releaseId;
  protected $rollbackConfigType = RollbackTargetConfig::class;
  protected $rollbackConfigDataType = '';
  
  public $rolloutId;
  
  public $rolloutToRollBack;
  
  public $targetId;
  
  public $validateOnly;

  
  public function setOverrideDeployPolicy($overrideDeployPolicy)
  {
    $this->overrideDeployPolicy = $overrideDeployPolicy;
  }
  
  public function getOverrideDeployPolicy()
  {
    return $this->overrideDeployPolicy;
  }
  
  public function setReleaseId($releaseId)
  {
    $this->releaseId = $releaseId;
  }
  
  public function getReleaseId()
  {
    return $this->releaseId;
  }
  
  public function setRollbackConfig(RollbackTargetConfig $rollbackConfig)
  {
    $this->rollbackConfig = $rollbackConfig;
  }
  
  public function getRollbackConfig()
  {
    return $this->rollbackConfig;
  }
  
  public function setRolloutId($rolloutId)
  {
    $this->rolloutId = $rolloutId;
  }
  
  public function getRolloutId()
  {
    return $this->rolloutId;
  }
  
  public function setRolloutToRollBack($rolloutToRollBack)
  {
    $this->rolloutToRollBack = $rolloutToRollBack;
  }
  
  public function getRolloutToRollBack()
  {
    return $this->rolloutToRollBack;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(RollbackTargetRequest::class, 'Google_Service_CloudDeploy_RollbackTargetRequest');
