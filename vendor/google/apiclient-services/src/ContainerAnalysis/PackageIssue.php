<?php


namespace Google\Service\ContainerAnalysis;

class PackageIssue extends \Google\Collection
{
  
  public const EFFECTIVE_SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const EFFECTIVE_SEVERITY_MINIMAL = 'MINIMAL';
  
  public const EFFECTIVE_SEVERITY_LOW = 'LOW';
  
  public const EFFECTIVE_SEVERITY_MEDIUM = 'MEDIUM';
  
  public const EFFECTIVE_SEVERITY_HIGH = 'HIGH';
  
  public const EFFECTIVE_SEVERITY_CRITICAL = 'CRITICAL';
  protected $collection_key = 'fileLocation';
  
  public $affectedCpeUri;
  
  public $affectedPackage;
  protected $affectedVersionType = Version::class;
  protected $affectedVersionDataType = '';
  
  public $effectiveSeverity;
  protected $fileLocationType = GrafeasV1FileLocation::class;
  protected $fileLocationDataType = 'array';
  
  public $fixAvailable;
  
  public $fixedCpeUri;
  
  public $fixedPackage;
  protected $fixedVersionType = Version::class;
  protected $fixedVersionDataType = '';
  
  public $packageType;

  
  public function setAffectedCpeUri($affectedCpeUri)
  {
    $this->affectedCpeUri = $affectedCpeUri;
  }
  
  public function getAffectedCpeUri()
  {
    return $this->affectedCpeUri;
  }
  
  public function setAffectedPackage($affectedPackage)
  {
    $this->affectedPackage = $affectedPackage;
  }
  
  public function getAffectedPackage()
  {
    return $this->affectedPackage;
  }
  
  public function setAffectedVersion(Version $affectedVersion)
  {
    $this->affectedVersion = $affectedVersion;
  }
  
  public function getAffectedVersion()
  {
    return $this->affectedVersion;
  }
  
  public function setEffectiveSeverity($effectiveSeverity)
  {
    $this->effectiveSeverity = $effectiveSeverity;
  }
  
  public function getEffectiveSeverity()
  {
    return $this->effectiveSeverity;
  }
  
  public function setFileLocation($fileLocation)
  {
    $this->fileLocation = $fileLocation;
  }
  
  public function getFileLocation()
  {
    return $this->fileLocation;
  }
  
  public function setFixAvailable($fixAvailable)
  {
    $this->fixAvailable = $fixAvailable;
  }
  
  public function getFixAvailable()
  {
    return $this->fixAvailable;
  }
  
  public function setFixedCpeUri($fixedCpeUri)
  {
    $this->fixedCpeUri = $fixedCpeUri;
  }
  
  public function getFixedCpeUri()
  {
    return $this->fixedCpeUri;
  }
  
  public function setFixedPackage($fixedPackage)
  {
    $this->fixedPackage = $fixedPackage;
  }
  
  public function getFixedPackage()
  {
    return $this->fixedPackage;
  }
  
  public function setFixedVersion(Version $fixedVersion)
  {
    $this->fixedVersion = $fixedVersion;
  }
  
  public function getFixedVersion()
  {
    return $this->fixedVersion;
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


class_alias(PackageIssue::class, 'Google_Service_ContainerAnalysis_PackageIssue');
