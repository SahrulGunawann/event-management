<?php


namespace Google\Service\ArtifactRegistry;

class PythonRepository extends \Google\Model
{
  
  public const PUBLIC_REPOSITORY_PUBLIC_REPOSITORY_UNSPECIFIED = 'PUBLIC_REPOSITORY_UNSPECIFIED';
  
  public const PUBLIC_REPOSITORY_PYPI = 'PYPI';
  protected $customRepositoryType = GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigPythonRepositoryCustomRepository::class;
  protected $customRepositoryDataType = '';
  
  public $publicRepository;

  
  public function setCustomRepository(GoogleDevtoolsArtifactregistryV1RemoteRepositoryConfigPythonRepositoryCustomRepository $customRepository)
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


class_alias(PythonRepository::class, 'Google_Service_ArtifactRegistry_PythonRepository');
