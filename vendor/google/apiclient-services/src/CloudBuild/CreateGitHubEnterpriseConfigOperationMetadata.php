<?php


namespace Google\Service\CloudBuild;

class CreateGitHubEnterpriseConfigOperationMetadata extends \Google\Model
{
  
  public $completeTime;
  
  public $createTime;
  
  public $githubEnterpriseConfig;

  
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
  
  public function setGithubEnterpriseConfig($githubEnterpriseConfig)
  {
    $this->githubEnterpriseConfig = $githubEnterpriseConfig;
  }
  
  public function getGithubEnterpriseConfig()
  {
    return $this->githubEnterpriseConfig;
  }
}


class_alias(CreateGitHubEnterpriseConfigOperationMetadata::class, 'Google_Service_CloudBuild_CreateGitHubEnterpriseConfigOperationMetadata');
