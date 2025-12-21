<?php


namespace Google\Service\CloudBuild;

class GitHubEventsConfig extends \Google\Model
{
  
  public $enterpriseConfigResourceName;
  
  public $installationId;
  
  public $name;
  
  public $owner;
  protected $pullRequestType = PullRequestFilter::class;
  protected $pullRequestDataType = '';
  protected $pushType = PushFilter::class;
  protected $pushDataType = '';

  
  public function setEnterpriseConfigResourceName($enterpriseConfigResourceName)
  {
    $this->enterpriseConfigResourceName = $enterpriseConfigResourceName;
  }
  
  public function getEnterpriseConfigResourceName()
  {
    return $this->enterpriseConfigResourceName;
  }
  
  public function setInstallationId($installationId)
  {
    $this->installationId = $installationId;
  }
  
  public function getInstallationId()
  {
    return $this->installationId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwner($owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setPullRequest(PullRequestFilter $pullRequest)
  {
    $this->pullRequest = $pullRequest;
  }
  
  public function getPullRequest()
  {
    return $this->pullRequest;
  }
  
  public function setPush(PushFilter $push)
  {
    $this->push = $push;
  }
  
  public function getPush()
  {
    return $this->push;
  }
}


class_alias(GitHubEventsConfig::class, 'Google_Service_CloudBuild_GitHubEventsConfig');
