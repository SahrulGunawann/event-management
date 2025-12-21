<?php


namespace Google\Service\Dataproc;

class RepositoryConfig extends \Google\Model
{
  protected $pypiRepositoryConfigType = PyPiRepositoryConfig::class;
  protected $pypiRepositoryConfigDataType = '';

  
  public function setPypiRepositoryConfig(PyPiRepositoryConfig $pypiRepositoryConfig)
  {
    $this->pypiRepositoryConfig = $pypiRepositoryConfig;
  }
  
  public function getPypiRepositoryConfig()
  {
    return $this->pypiRepositoryConfig;
  }
}


class_alias(RepositoryConfig::class, 'Google_Service_Dataproc_RepositoryConfig');
