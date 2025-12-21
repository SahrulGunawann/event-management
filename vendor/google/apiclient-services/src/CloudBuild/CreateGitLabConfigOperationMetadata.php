<?php


namespace Google\Service\CloudBuild;

class CreateGitLabConfigOperationMetadata extends \Google\Model
{
  
  public $completeTime;
  
  public $createTime;
  
  public $gitlabConfig;

  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGitlabConfig($gitlabConfig)
  {
    $this->gitlabConfig = $gitlabConfig;
  }
  
  public function getGitlabConfig()
  {
    return $this->gitlabConfig;
  }
}


class_alias(CreateGitLabConfigOperationMetadata::class, 'Google_Service_CloudBuild_CreateGitLabConfigOperationMetadata');
