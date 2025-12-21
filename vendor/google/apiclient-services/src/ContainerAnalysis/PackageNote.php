<?php


namespace Google\Service\ContainerAnalysis;

class PackageNote extends \Google\Collection
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_X86 = 'X86';
  
  public const ARCHITECTURE_X64 = 'X64';
  protected $collection_key = 'distribution';
  
  public $architecture;
  
  public $cpeUri;
  
  public $description;
  protected $digestType = Digest::class;
  protected $digestDataType = 'array';
  protected $distributionType = Distribution::class;
  protected $distributionDataType = 'array';
  protected $licenseType = License::class;
  protected $licenseDataType = '';
  
  public $maintainer;
  
  public $name;
  
  public $packageType;
  
  public $url;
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setDistribution($distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  
  public function setLicense(License $license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
  
  public function setMaintainer($maintainer)
  {
    $this->maintainer = $maintainer;
  }
  
  public function getMaintainer()
  {
    return $this->maintainer;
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
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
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


class_alias(PackageNote::class, 'Google_Service_ContainerAnalysis_PackageNote');
