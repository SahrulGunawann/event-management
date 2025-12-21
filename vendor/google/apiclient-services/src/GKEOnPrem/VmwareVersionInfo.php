<?php


namespace Google\Service\GKEOnPrem;

class VmwareVersionInfo extends \Google\Collection
{
  protected $collection_key = 'dependencies';
  protected $dependenciesType = UpgradeDependency::class;
  protected $dependenciesDataType = 'array';
  
  public $hasDependencies;
  
  public $isInstalled;
  
  public $version;

  
  public function setDependencies($dependencies)
  {
    $this->dependencies = $dependencies;
  }
  
  public function getDependencies()
  {
    return $this->dependencies;
  }
  
  public function setHasDependencies($hasDependencies)
  {
    $this->hasDependencies = $hasDependencies;
  }
  
  public function getHasDependencies()
  {
    return $this->hasDependencies;
  }
  
  public function setIsInstalled($isInstalled)
  {
    $this->isInstalled = $isInstalled;
  }
  
  public function getIsInstalled()
  {
    return $this->isInstalled;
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


class_alias(VmwareVersionInfo::class, 'Google_Service_GKEOnPrem_VmwareVersionInfo');
