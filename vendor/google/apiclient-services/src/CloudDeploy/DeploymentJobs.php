<?php


namespace Google\Service\CloudDeploy;

class DeploymentJobs extends \Google\Model
{
  protected $deployJobType = Job::class;
  protected $deployJobDataType = '';
  protected $postdeployJobType = Job::class;
  protected $postdeployJobDataType = '';
  protected $predeployJobType = Job::class;
  protected $predeployJobDataType = '';
  protected $verifyJobType = Job::class;
  protected $verifyJobDataType = '';

  
  public function setDeployJob(Job $deployJob)
  {
    $this->deployJob = $deployJob;
  }
  
  public function getDeployJob()
  {
    return $this->deployJob;
  }
  
  public function setPostdeployJob(Job $postdeployJob)
  {
    $this->postdeployJob = $postdeployJob;
  }
  
  public function getPostdeployJob()
  {
    return $this->postdeployJob;
  }
  
  public function setPredeployJob(Job $predeployJob)
  {
    $this->predeployJob = $predeployJob;
  }
  
  public function getPredeployJob()
  {
    return $this->predeployJob;
  }
  
  public function setVerifyJob(Job $verifyJob)
  {
    $this->verifyJob = $verifyJob;
  }
  
  public function getVerifyJob()
  {
    return $this->verifyJob;
  }
}


class_alias(DeploymentJobs::class, 'Google_Service_CloudDeploy_DeploymentJobs');
