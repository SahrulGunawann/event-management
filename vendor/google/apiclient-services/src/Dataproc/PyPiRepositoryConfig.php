<?php


namespace Google\Service\Dataproc;

class PyPiRepositoryConfig extends \Google\Model
{
  
  public $pypiRepository;

  
  public function setPypiRepository($pypiRepository)
  {
    $this->pypiRepository = $pypiRepository;
  }
  
  public function getPypiRepository()
  {
    return $this->pypiRepository;
  }
}


class_alias(PyPiRepositoryConfig::class, 'Google_Service_Dataproc_PyPiRepositoryConfig');
