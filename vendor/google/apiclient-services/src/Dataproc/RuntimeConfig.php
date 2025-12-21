<?php


namespace Google\Service\Dataproc;

class RuntimeConfig extends \Google\Model
{
  protected $autotuningConfigType = AutotuningConfig::class;
  protected $autotuningConfigDataType = '';
  
  public $cohort;
  
  public $containerImage;
  
  public $properties;
  protected $repositoryConfigType = RepositoryConfig::class;
  protected $repositoryConfigDataType = '';
  
  public $version;

  
  public function setAutotuningConfig(AutotuningConfig $autotuningConfig)
  {
    $this->autotuningConfig = $autotuningConfig;
  }
  
  public function getAutotuningConfig()
  {
    return $this->autotuningConfig;
  }
  
  public function setCohort($cohort)
  {
    $this->cohort = $cohort;
  }
  
  public function getCohort()
  {
    return $this->cohort;
  }
  
  public function setContainerImage($containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setRepositoryConfig(RepositoryConfig $repositoryConfig)
  {
    $this->repositoryConfig = $repositoryConfig;
  }
  
  public function getRepositoryConfig()
  {
    return $this->repositoryConfig;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(RuntimeConfig::class, 'Google_Service_Dataproc_RuntimeConfig');
