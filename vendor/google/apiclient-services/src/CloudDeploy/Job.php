<?php


namespace Google\Service\CloudDeploy;

class Job extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ABORTED = 'ABORTED';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public const STATE_IGNORED = 'IGNORED';
  protected $advanceChildRolloutJobType = AdvanceChildRolloutJob::class;
  protected $advanceChildRolloutJobDataType = '';
  protected $createChildRolloutJobType = CreateChildRolloutJob::class;
  protected $createChildRolloutJobDataType = '';
  protected $deployJobType = DeployJob::class;
  protected $deployJobDataType = '';
  
  public $id;
  
  public $jobRun;
  protected $postdeployJobType = PostdeployJob::class;
  protected $postdeployJobDataType = '';
  protected $predeployJobType = PredeployJob::class;
  protected $predeployJobDataType = '';
  
  public $skipMessage;
  
  public $state;
  protected $verifyJobType = VerifyJob::class;
  protected $verifyJobDataType = '';

  
  public function setAdvanceChildRolloutJob(AdvanceChildRolloutJob $advanceChildRolloutJob)
  {
    $this->advanceChildRolloutJob = $advanceChildRolloutJob;
  }
  
  public function getAdvanceChildRolloutJob()
  {
    return $this->advanceChildRolloutJob;
  }
  
  public function setCreateChildRolloutJob(CreateChildRolloutJob $createChildRolloutJob)
  {
    $this->createChildRolloutJob = $createChildRolloutJob;
  }
  
  public function getCreateChildRolloutJob()
  {
    return $this->createChildRolloutJob;
  }
  
  public function setDeployJob(DeployJob $deployJob)
  {
    $this->deployJob = $deployJob;
  }
  
  public function getDeployJob()
  {
    return $this->deployJob;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJobRun($jobRun)
  {
    $this->jobRun = $jobRun;
  }
  
  public function getJobRun()
  {
    return $this->jobRun;
  }
  
  public function setPostdeployJob(PostdeployJob $postdeployJob)
  {
    $this->postdeployJob = $postdeployJob;
  }
  
  public function getPostdeployJob()
  {
    return $this->postdeployJob;
  }
  
  public function setPredeployJob(PredeployJob $predeployJob)
  {
    $this->predeployJob = $predeployJob;
  }
  
  public function getPredeployJob()
  {
    return $this->predeployJob;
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
  
  public function setVerifyJob(VerifyJob $verifyJob)
  {
    $this->verifyJob = $verifyJob;
  }
  
  public function getVerifyJob()
  {
    return $this->verifyJob;
  }
}


class_alias(Job::class, 'Google_Service_CloudDeploy_Job');
