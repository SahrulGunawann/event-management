<?php


namespace Google\Service\CloudBuild;

class RepositoryEventConfig extends \Google\Model
{
  protected $pullRequestType = PullRequestFilter::class;
  protected $pullRequestDataType = '';
  protected $pushType = PushFilter::class;
  protected $pushDataType = '';
  
  public $repository;
  
  public $repositoryType;

  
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
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRepositoryType($repositoryType)
  {
    $this->repositoryType = $repositoryType;
  }
  
  public function getRepositoryType()
  {
    return $this->repositoryType;
  }
}


class_alias(RepositoryEventConfig::class, 'Google_Service_CloudBuild_RepositoryEventConfig');
