<?php


namespace Google\Service\CloudAsset;

class VersionedPackage extends \Google\Model
{
  
  public $architecture;
  
  public $packageName;
  
  public $version;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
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


class_alias(VersionedPackage::class, 'Google_Service_CloudAsset_VersionedPackage');
