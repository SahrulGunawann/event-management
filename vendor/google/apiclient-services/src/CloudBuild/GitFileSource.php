<?php


namespace Google\Service\CloudBuild;

class GitFileSource extends \Google\Model
{
  
  public $bitbucketServerConfig;
  
  public $githubEnterpriseConfig;
  
  public $path;
  
  public $repoType;
  
  public $repository;
  
  public $revision;
  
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
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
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
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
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


class_alias(GitFileSource::class, 'Google_Service_CloudBuild_GitFileSource');
