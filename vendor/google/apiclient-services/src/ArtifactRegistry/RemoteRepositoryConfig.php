<?php


namespace Google\Service\ArtifactRegistry;

class RemoteRepositoryConfig extends \Google\Model
{
  protected $aptRepositoryType = AptRepository::class;
  protected $aptRepositoryDataType = '';
  protected $commonRepositoryType = CommonRemoteRepository::class;
  protected $commonRepositoryDataType = '';
  
  public $description;
  
  public $disableUpstreamValidation;
  protected $dockerRepositoryType = DockerRepository::class;
  protected $dockerRepositoryDataType = '';
  protected $mavenRepositoryType = MavenRepository::class;
  protected $mavenRepositoryDataType = '';
  protected $npmRepositoryType = NpmRepository::class;
  protected $npmRepositoryDataType = '';
  protected $pythonRepositoryType = PythonRepository::class;
  protected $pythonRepositoryDataType = '';
  protected $upstreamCredentialsType = UpstreamCredentials::class;
  protected $upstreamCredentialsDataType = '';
  protected $yumRepositoryType = YumRepository::class;
  protected $yumRepositoryDataType = '';

  
  public function setAptRepository(AptRepository $aptRepository)
  {
    $this->aptRepository = $aptRepository;
  }
  
  public function getAptRepository()
  {
    return $this->aptRepository;
  }
  
  public function setCommonRepository(CommonRemoteRepository $commonRepository)
  {
    $this->commonRepository = $commonRepository;
  }
  
  public function getCommonRepository()
  {
    return $this->commonRepository;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisableUpstreamValidation($disableUpstreamValidation)
  {
    $this->disableUpstreamValidation = $disableUpstreamValidation;
  }
  
  public function getDisableUpstreamValidation()
  {
    return $this->disableUpstreamValidation;
  }
  
  public function setDockerRepository(DockerRepository $dockerRepository)
  {
    $this->dockerRepository = $dockerRepository;
  }
  
  public function getDockerRepository()
  {
    return $this->dockerRepository;
  }
  
  public function setMavenRepository(MavenRepository $mavenRepository)
  {
    $this->mavenRepository = $mavenRepository;
  }
  
  public function getMavenRepository()
  {
    return $this->mavenRepository;
  }
  
  public function setNpmRepository(NpmRepository $npmRepository)
  {
    $this->npmRepository = $npmRepository;
  }
  
  public function getNpmRepository()
  {
    return $this->npmRepository;
  }
  
  public function setPythonRepository(PythonRepository $pythonRepository)
  {
    $this->pythonRepository = $pythonRepository;
  }
  
  public function getPythonRepository()
  {
    return $this->pythonRepository;
  }
  
  public function setUpstreamCredentials(UpstreamCredentials $upstreamCredentials)
  {
    $this->upstreamCredentials = $upstreamCredentials;
  }
  
  public function getUpstreamCredentials()
  {
    return $this->upstreamCredentials;
  }
  
  public function setYumRepository(YumRepository $yumRepository)
  {
    $this->yumRepository = $yumRepository;
  }
  
  public function getYumRepository()
  {
    return $this->yumRepository;
  }
}


class_alias(RemoteRepositoryConfig::class, 'Google_Service_ArtifactRegistry_RemoteRepositoryConfig');
