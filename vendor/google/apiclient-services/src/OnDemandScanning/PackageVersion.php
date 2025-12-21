<?php


namespace Google\Service\OnDemandScanning;

class PackageVersion extends \Google\Collection
{
  protected $collection_key = 'licenses';
  
  public $licenses;
  
  public $name;
  
  public $version;

  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(PackageVersion::class, 'Google_Service_OnDemandScanning_PackageVersion');
