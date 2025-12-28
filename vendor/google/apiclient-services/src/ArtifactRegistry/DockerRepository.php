<?php


namespace Google\Service\ArtifactRegistry;

class DockerRepository extends \Google\Model
{
  
  public const PUBLIC_REPOSITORY_PUBLIC_REPOSITORY_UNSPECIFIED = 'PUBLIC_REPOSITORY_UNSPECIFIED';
  
  public const PUBLIC_REPOSITORY_DOCKER_HUB = 'DOCKER_HUB';
  protected $customRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigDockerRepositoryCustomRepository::class;
  protected $customRepositoryDataType = '';
  
  public $publicRepository;

  
  public function setCustomRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigDockerRepositoryCustomRepository $customRepository)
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


class_alias(DockerRepository::class, 'Google_Service_ArtifactRegistry_DockerRepository');
