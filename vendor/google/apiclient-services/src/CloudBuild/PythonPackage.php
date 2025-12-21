<?php


namespace Google\Service\CloudBuild;

class PythonPackage extends \Google\Collection
{
  protected $collection_key = 'paths';
  
  public $paths;
  
  public $repository;

  
  public function setPaths($paths)
  {
    $this->paths = $paths;
  }
  
  public function getPaths()
  {
    return $this->paths;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
}


class_alias(PythonPackage::class, 'Google_Service_CloudBuild_PythonPackage');
