<?php


namespace Google\Service\CloudBuild;

class BitbucketServerTriggerConfig extends \Google\Model
{
  protected $bitbucketServerConfig;
  protected $bitbucketServerConfigType = BitbucketServerConfig::class;
  protected $bitbucketServerConfigDataType = '';
  
  public $bitbucketServerConfigResource;
  
  public $projectKey;
  protected $pullRequest;
  protected $pullRequestType = PullRequestFilter::class;
  protected $pullRequestDataType = '';
  protected $push;
  protected $pushType = PushFilter::class;
  protected $pushDataType = '';
  
  public $repoSlug;

  
  public function setBitbucketServerConfig(BitbucketServerConfig $bitbucketServerConfig)
  {
    $this->bitbucketServerConfig = $bitbucketServerConfig;
  }
  
  public function getBitbucketServerConfig()
  {
    return $this->bitbucketServerConfig;
  }
  
  public function setBitbucketServerConfigResource($bitbucketServerConfigResource)
  {
    $this->bitbucketServerConfigResource = $bitbucketServerConfigResource;
  }
  
  public function getBitbucketServerConfigResource()
  {
    return $this->bitbucketServerConfigResource;
  }
  
  public function setProjectKey($projectKey)
  {
    $this->projectKey = $projectKey;
  }
  
  public function getProjectKey()
  {
    return $this->projectKey;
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
  
  public function setRepoSlug($repoSlug)
  {
    $this->repoSlug = $repoSlug;
  }
  
  public function getRepoSlug()
  {
    return $this->repoSlug;
  }
}


class_alias(BitbucketServerTriggerConfig::class, 'Google_Service_CloudBuild_BitbucketServerTriggerConfig');
