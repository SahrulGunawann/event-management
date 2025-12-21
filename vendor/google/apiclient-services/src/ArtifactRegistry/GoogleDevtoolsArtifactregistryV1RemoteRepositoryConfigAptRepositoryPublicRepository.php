<?php


namespace Google\Service\ArtifactRegistry;

class GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryPublicRepository extends \Google\Model
{
  
  public const REPOSITORY_BASE_REPOSITORY_BASE_UNSPECIFIED = 'REPOSITORY_BASE_UNSPECIFIED';
  
  public const REPOSITORY_BASE_DEBIAN = 'DEBIAN';
  
  public const REPOSITORY_BASE_UBUNTU = 'UBUNTU';
  
  public const REPOSITORY_BASE_DEBIAN_SNAPSHOT = 'DEBIAN_SNAPSHOT';
  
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


class_alias(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryPublicRepository::class, 'Google_Service_ArtifactRegistry_GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryPublicRepository');
