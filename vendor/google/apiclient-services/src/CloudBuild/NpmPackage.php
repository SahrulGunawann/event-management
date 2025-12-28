<?php


namespace Google\Service\CloudBuild;

class NpmPackage extends \Google\Model
{
  
  public $packagePath;
  
  public $repository;

  
  public function setPackagePath($packagePath)
  {
    $this->packagePath = $packagePath;
  }
  
  public function getPackagePath()
  {
    return $this->packagePath;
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


class_alias(NpmPackage::class, 'Google_Service_CloudBuild_NpmPackage');
