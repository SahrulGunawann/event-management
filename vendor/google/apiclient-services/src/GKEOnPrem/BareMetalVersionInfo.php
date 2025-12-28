<?php


namespace Google\Service\GKEOnPrem;

class BareMetalVersionInfo extends \Google\Collection
{
  protected $collection_key = 'dependencies';
  protected $dependenciesType = UpgradeDependency::class;
  protected $dependenciesDataType = 'array';
  
  public $hasDependencies;
  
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
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(BareMetalVersionInfo::class, 'Google_Service_GKEOnPrem_BareMetalVersionInfo');
