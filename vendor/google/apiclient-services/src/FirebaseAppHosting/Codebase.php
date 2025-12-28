<?php


namespace Google\Service\FirebaseAppHosting;

class Codebase extends \Google\Model
{
  
  public $repository;
  
  public $rootDirectory;

  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRootDirectory($rootDirectory)
  {
    $this->rootDirectory = $rootDirectory;
  }
  
  public function getRootDirectory()
  {
    return $this->rootDirectory;
  }
}


class_alias(Codebase::class, 'Google_Service_FirebaseAppHosting_Codebase');
