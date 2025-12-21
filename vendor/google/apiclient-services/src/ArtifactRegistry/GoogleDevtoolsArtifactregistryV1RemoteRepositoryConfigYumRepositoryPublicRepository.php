<?php


namespace Google\Service\ArtifactRegistry;

class GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryPublicRepository extends \Google\Model
{
  
  public const REPOSITORY_BASE_REPOSITORY_BASE_UNSPECIFIED = 'REPOSITORY_BASE_UNSPECIFIED';
  
  public const REPOSITORY_BASE_CENTOS = 'CENTOS';
  
  public const REPOSITORY_BASE_CENTOS_DEBUG = 'CENTOS_DEBUG';
  
  public const REPOSITORY_BASE_CENTOS_VAULT = 'CENTOS_VAULT';
  
  public const REPOSITORY_BASE_CENTOS_STREAM = 'CENTOS_STREAM';
  
  public const REPOSITORY_BASE_ROCKY = 'ROCKY';
  
  public const REPOSITORY_BASE_EPEL = 'EPEL';
  
  public $repositoryBase;
  
  public $repositoryPath;

  
  public function setRepositoryBase($repositoryBase)
  {
    $this->repositoryBase = $repositoryBase;
  }
  
  public function getRepositoryBase()
  {
    return $this->repositoryBase;
  }
  
  public function setRepositoryPath($repositoryPath)
  {
    $this->repositoryPath = $repositoryPath;
  }
  
  public function getRepositoryPath()
  {
    return $this->repositoryPath;
  }
}


class_alias(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryPublicRepository::class, 'Google_Service_ArtifactRegistry_GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryPublicRepository');
