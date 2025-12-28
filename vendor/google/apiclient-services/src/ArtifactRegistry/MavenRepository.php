<?php


namespace Google\Service\ArtifactRegistry;

class MavenRepository extends \Google\Model
{
  
  public const PUBLIC_REPOSITORY_PUBLIC_REPOSITORY_UNSPECIFIED = 'PUBLIC_REPOSITORY_UNSPECIFIED';
  
  public const PUBLIC_REPOSITORY_MAVEN_CENTRAL = 'MAVEN_CENTRAL';
  protected $customRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigMavenRepositoryCustomRepository::class;
  protected $customRepositoryDataType = '';
  
  public $publicRepository;

  
  public function setCustomRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigMavenRepositoryCustomRepository $customRepository)
  {
    $this->customRepository = $customRepository;
  }
  
  public function getCustomRepository()
  {
    return $this->customRepository;
  }
  
  public function setPublicRepository($publicRepository)
  {
    $this->publicRepository = $publicRepository;
  }
  
  public function getPublicRepository()
  {
    return $this->publicRepository;
  }
}


class_alias(MavenRepository::class, 'Google_Service_ArtifactRegistry_MavenRepository');
