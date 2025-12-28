<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskExecutionSpec extends \Google\Model
{
  
  public $args;
  
  public $kmsKey;
  
  public $maxJobExecutionLifetime;
  
  public $project;
  
  public $serviceAccount;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setMaxJobExecutionLifetime($maxJobExecutionLifetime)
  {
    $this->maxJobExecutionLifetime = $maxJobExecutionLifetime;
  }
  
  public function getMaxJobExecutionLifetime()
  {
    return $this->maxJobExecutionLifetime;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudDataplexV1TaskExecutionSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskExecutionSpec');
