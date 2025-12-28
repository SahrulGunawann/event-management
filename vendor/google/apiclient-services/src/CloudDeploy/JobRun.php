<?php


namespace Google\Service\CloudDeploy;

class JobRun extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  protected $advanceChildRolloutJobRunType = AdvanceChildRolloutJobRun::class;
  protected $advanceChildRolloutJobRunDataType = '';
  protected $createChildRolloutJobRunType = CreateChildRolloutJobRun::class;
  protected $createChildRolloutJobRunDataType = '';
  
  public $createTime;
  protected $deployJobRunType = DeployJobRun::class;
  protected $deployJobRunDataType = '';
  
  public $endTime;
  
  public $etag;
  
  public $jobId;
  
  public $name;
  
  public $phaseId;
  protected $postdeployJobRunType = PostdeployJobRun::class;
  protected $postdeployJobRunDataType = '';
  protected $predeployJobRunType = PredeployJobRun::class;
  protected $predeployJobRunDataType = '';
  
  public $startTime;
  
  public $state;
  
  public $uid;
  protected $verifyJobRunType = VerifyJobRun::class;
  protected $verifyJobRunDataType = '';

  
  public function setAdvanceChildRolloutJobRun(AdvanceChildRolloutJobRun $advanceChildRolloutJobRun)
  {
    $this->advanceChildRolloutJobRun = $advanceChildRolloutJobRun;
  }
  
  public function getAdvanceChildRolloutJobRun()
  {
    return $this->advanceChildRolloutJobRun;
  }
  
  public function setCreateChildRolloutJobRun(CreateChildRolloutJobRun $createChildRolloutJobRun)
  {
    $this->createChildRolloutJobRun = $createChildRolloutJobRun;
  }
  
  public function getCreateChildRolloutJobRun()
  {
    return $this->createChildRolloutJobRun;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployJobRun(DeployJobRun $deployJobRun)
  {
    $this->deployJobRun = $deployJobRun;
  }
  
  public function getDeployJobRun()
  {
    return $this->deployJobRun;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhaseId($phaseId)
  {
    $this->phaseId = $phaseId;
  }
  
  public function getPhaseId()
  {
    return $this->phaseId;
  }
  
  public function setPostdeployJobRun(PostdeployJobRun $postdeployJobRun)
  {
    $this->postdeployJobRun = $postdeployJobRun;
  }
  
  public function getPostdeployJobRun()
  {
    return $this->postdeployJobRun;
  }
  
  public function setPredeployJobRun(PredeployJobRun $predeployJobRun)
  {
    $this->predeployJobRun = $predeployJobRun;
  }
  
  public function getPredeployJobRun()
  {
    return $this->predeployJobRun;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setVerifyJobRun(VerifyJobRun $verifyJobRun)
  {
    $this->verifyJobRun = $verifyJobRun;
  }
  
  public function getVerifyJobRun()
  {
    return $this->verifyJobRun;
  }
}


class_alias(JobRun::class, 'Google_Service_CloudDeploy_JobRun');
