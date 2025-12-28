<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1GitSourceDependency extends \Google\Model
{
  
  public $depth;
  
  public $destPath;
  
  public $recurseSubmodules;
  protected $repositoryType = GoogleDevtoolsCloudbuildV1GitSourceRepository::class;
  protected $repositoryDataType = '';
  
  public $revision;

  
  public function setDepth($depth)
  {
    $this->depth = $depth;
  }
  
  public function getDepth()
  {
    return $this->depth;
  }
  
  public function setDestPath($destPath)
  {
    $this->destPath = $destPath;
  }
  
  public function getDestPath()
  {
    return $this->destPath;
  }
  
  public function setRecurseSubmodules($recurseSubmodules)
  {
    $this->recurseSubmodules = $recurseSubmodules;
  }
  
  public function getRecurseSubmodules()
  {
    return $this->recurseSubmodules;
  }
  
  public function setRepository(GoogleDevtoolsCloudbuildV1GitSourceRepository $repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1GitSourceDependency::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1GitSourceDependency');
