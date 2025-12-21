<?php


namespace Google\Service\ArtifactRegistry;

class AptArtifact extends \Google\Model
{
  
  public const PACKAGE_TYPE_PACKAGE_TYPE_UNSPECIFIED = 'PACKAGE_TYPE_UNSPECIFIED';
  
  public const PACKAGE_TYPE_BINARY = 'BINARY';
  
  public const PACKAGE_TYPE_SOURCE = 'SOURCE';
  
  public $architecture;
  
  public $component;
  
  public $controlFile;
  
  public $name;
  
  public $packageName;
  
  public $packageType;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setComponent($component)
  {
    $this->component = $component;
  }
  
  public function getComponent()
  {
    return $this->component;
  }
  
  public function setControlFile($controlFile)
  {
    $this->controlFile = $controlFile;
  }
  
  public function getControlFile()
  {
    return $this->controlFile;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setPackageType($packageType)
  {
    $this->packageType = $packageType;
  }
  
  public function getPackageType()
  {
    return $this->packageType;
  }
}


class_alias(AptArtifact::class, 'Google_Service_ArtifactRegistry_AptArtifact');
