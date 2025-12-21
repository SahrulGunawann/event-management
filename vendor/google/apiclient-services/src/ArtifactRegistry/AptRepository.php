<?php


namespace Google\Service\ArtifactRegistry;

class AptRepository extends \Google\Model
{
  protected $customRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryCustomRepository::class;
  protected $customRepositoryDataType = '';
  protected $publicRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryPublicRepository::class;
  protected $publicRepositoryDataType = '';

  
  public function setCustomRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryCustomRepository $customRepository)
  {
    $this->customRepository = $customRepository;
  }
  
  public function getCustomRepository()
  {
    return $this->customRepository;
  }
  
  public function setPublicRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigAptRepositoryPublicRepository $publicRepository)
  {
    $this->publicRepository = $publicRepository;
  }
  
  public function getPublicRepository()
  {
    return $this->publicRepository;
  }
}


class_alias(AptRepository::class, 'Google_Service_ArtifactRegistry_AptRepository');
