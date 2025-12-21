<?php


namespace Google\Service\CloudDeploy;

class Phase extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ABORTED = 'ABORTED';
  
  public const STATE_SKIPPED = 'SKIPPED';
  protected $childRolloutJobsType = ChildRolloutJobs::class;
  protected $childRolloutJobsDataType = '';
  protected $deploymentJobsType = DeploymentJobs::class;
  protected $deploymentJobsDataType = '';
  
  public $id;
  
  public $skipMessage;
  
  public $state;

  
  public function setChildRolloutJobs(ChildRolloutJobs $childRolloutJobs)
  {
    $this->childRolloutJobs = $childRolloutJobs;
  }
  
  public function getChildRolloutJobs()
  {
    return $this->childRolloutJobs;
  }
  
  public function setDeploymentJobs(DeploymentJobs $deploymentJobs)
  {
    $this->deploymentJobs = $deploymentJobs;
  }
  
  public function getDeploymentJobs()
  {
    return $this->deploymentJobs;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSkipMessage($skipMessage)
  {
    $this->skipMessage = $skipMessage;
  }
  
  public function getSkipMessage()
  {
    return $this->skipMessage;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Phase::class, 'Google_Service_CloudDeploy_Phase');
