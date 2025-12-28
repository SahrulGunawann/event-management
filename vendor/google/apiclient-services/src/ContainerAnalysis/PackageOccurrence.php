<?php


namespace Google\Service\ContainerAnalysis;

class PackageOccurrence extends \Google\Collection
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_X86 = 'X86';
  
  public const ARCHITECTURE_X64 = 'X64';
  protected $collection_key = 'location';
  
  public $architecture;
  
  public $cpeUri;
  protected $licenseType = License::class;
  protected $licenseDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = 'array';
  
  public $name;
  
  public $packageType;
  protected $versionType = Version::class;
  protected $versionDataType = '';

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setLicense(License $license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackageType($packageType)
  {
    $this->packageType = $packageType;
  }
  
  public function getPackageType()
  {
    return $this->packageType;
  }
  
  public function setVersion(Version $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(PackageOccurrence::class, 'Google_Service_ContainerAnalysis_PackageOccurrence');
