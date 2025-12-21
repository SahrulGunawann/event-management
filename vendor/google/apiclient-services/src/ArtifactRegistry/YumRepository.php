<?php


namespace Google\Service\ArtifactRegistry;

class YumRepository extends \Google\Model
{
  protected $customRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryCustomRepository::class;
  protected $customRepositoryDataType = '';
  protected $publicRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryPublicRepository::class;
  protected $publicRepositoryDataType = '';

  
  public function setCustomRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryCustomRepository $customRepository)
  {
    $this->customRepository = $customRepository;
  }
  
  public function getCustomRepository()
  {
    return $this->customRepository;
  }
  
  public function setPublicRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigYumRepositoryPublicRepository $publicRepository)
  {
    $this->publicRepository = $publicRepository;
  }
  
  public function getPublicRepository()
  {
    return $this->publicRepository;
  }
}


class_alias(YumRepository::class, 'Google_Service_ArtifactRegistry_YumRepository');
