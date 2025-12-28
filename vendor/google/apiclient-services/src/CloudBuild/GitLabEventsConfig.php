<?php


namespace Google\Service\CloudBuild;

class GitLabEventsConfig extends \Google\Model
{
  protected $gitlabConfigType = GitLabConfig::class;
  protected $gitlabConfigDataType = '';
  
  public $gitlabConfigResource;
  
  public $projectNamespace;
  protected $pullRequestType = PullRequestFilter::class;
  protected $pullRequestDataType = '';
  protected $pushType = PushFilter::class;
  protected $pushDataType = '';

  
  public function setGitlabConfig(GitLabConfig $gitlabConfig)
  {
    $this->gitlabConfig = $gitlabConfig;
  }
  
  public function getGitlabConfig()
  {
    return $this->gitlabConfig;
  }
  
  public function setGitlabConfigResource($gitlabConfigResource)
  {
    $this->gitlabConfigResource = $gitlabConfigResource;
  }
  
  public function getGitlabConfigResource()
  {
    return $this->gitlabConfigResource;
  }
  
  public function setProjectNamespace($projectNamespace)
  {
    $this->projectNamespace = $projectNamespace;
  }
  
  public function getProjectNamespace()
  {
    return $this->projectNamespace;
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


class_alias(GitLabEventsConfig::class, 'Google_Service_CloudBuild_GitLabEventsConfig');
