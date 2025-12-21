<?php


namespace Google\Service\CloudBuild;

class GitRepoSource extends \Google\Model
{
  
  public $bitbucketServerConfig;
  
  public $githubEnterpriseConfig;
  
  public $ref;
  
  public $repoType;
  
  public $repository;
  
  public $uri;

  
  public function setBitbucketServerConfig($bitbucketServerConfig)
  {
    $this->bitbucketServerConfig = $bitbucketServerConfig;
  }
  
  public function getBitbucketServerConfig()
  {
    return $this->bitbucketServerConfig;
  }
  
  public function setGithubEnterpriseConfig($githubEnterpriseConfig)
  {
    $this->githubEnterpriseConfig = $githubEnterpriseConfig;
  }
  
  public function getGithubEnterpriseConfig()
  {
    return $this->githubEnterpriseConfig;
  }
  
  public function setRef($ref)
  {
    $this->ref = $ref;
  }
  
  public function getRef()
  {
    return $this->ref;
  }
  
  public function setRepoType($repoType)
  {
    $this->repoType = $repoType;
  }
  
  public function getRepoType()
  {
    return $this->repoType;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GitRepoSource::class, 'Google_Service_CloudBuild_GitRepoSource');
