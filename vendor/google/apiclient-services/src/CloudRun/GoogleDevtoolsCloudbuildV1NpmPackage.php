<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1NpmPackage extends \Google\Model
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


class_alias(GoogleDevtoolsCloudbuildV1NpmPackage::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1NpmPackage');
