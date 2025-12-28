<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1GoModule extends \Google\Model
{
  
  public $modulePath;
  
  public $moduleVersion;
  
  public $repositoryLocation;
  
  public $repositoryName;
  
  public $repositoryProjectId;
  
  public $sourcePath;

  
  public function setModulePath($modulePath)
  {
    $this->modulePath = $modulePath;
  }
  
  public function getModulePath()
  {
    return $this->modulePath;
  }
  
  public function setModuleVersion($moduleVersion)
  {
    $this->moduleVersion = $moduleVersion;
  }
  
  public function getModuleVersion()
  {
    return $this->moduleVersion;
  }
  
  public function setRepositoryLocation($repositoryLocation)
  {
    $this->repositoryLocation = $repositoryLocation;
  }
  
  public function getRepositoryLocation()
  {
    return $this->repositoryLocation;
  }
  
  public function setRepositoryName($repositoryName)
  {
    $this->repositoryName = $repositoryName;
  }
  
  public function getRepositoryName()
  {
    return $this->repositoryName;
  }
  
  public function setRepositoryProjectId($repositoryProjectId)
  {
    $this->repositoryProjectId = $repositoryProjectId;
  }
  
  public function getRepositoryProjectId()
  {
    return $this->repositoryProjectId;
  }
  
  public function setSourcePath($sourcePath)
  {
    $this->sourcePath = $sourcePath;
  }
  
  public function getSourcePath()
  {
    return $this->sourcePath;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1GoModule::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1GoModule');
