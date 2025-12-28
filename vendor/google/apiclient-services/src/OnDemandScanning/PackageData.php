<?php


namespace Google\Service\OnDemandScanning;

class PackageData extends \Google\Collection
{
  public const PACKAGE_TYPE_PACKAGE_TYPE_UNSPECIFIED = 'PACKAGE_TYPE_UNSPECIFIED';
  
  public const PACKAGE_TYPE_OS = 'OS';
  
  public const PACKAGE_TYPE_MAVEN = 'MAVEN';
  
  public const PACKAGE_TYPE_GO = 'GO';
  
  public const PACKAGE_TYPE_GO_STDLIB = 'GO_STDLIB';
  
  public const PACKAGE_TYPE_PYPI = 'PYPI';
  
  public const PACKAGE_TYPE_NPM = 'NPM';
  
  public const PACKAGE_TYPE_NUGET = 'NUGET';
  
  public const PACKAGE_TYPE_RUBYGEMS = 'RUBYGEMS';
  
  public const PACKAGE_TYPE_RUST = 'RUST';
  
  public const PACKAGE_TYPE_COMPOSER = 'COMPOSER';
  
  public const PACKAGE_TYPE_SWIFT = 'SWIFT';
  protected $collection_key = 'patchedCve';
  
  public $architecture;
  protected $binarySourceInfoType = BinarySourceInfo::class;
  protected $binarySourceInfoDataType = 'array';
  protected $binaryVersionType = PackageVersion::class;
  protected $binaryVersionDataType = '';
  
  public $cpeUri;
  protected $dependencyChainType = LanguagePackageDependency::class;
  protected $dependencyChainDataType = 'array';
  protected $fileLocationType = FileLocation::class;
  protected $fileLocationDataType = 'array';
  
  public $hashDigest;
  protected $layerDetailsType = LayerDetails::class;
  protected $layerDetailsDataType = '';
  
  public $licenses;
  protected $maintainerType = Maintainer::class;
  protected $maintainerDataType = '';
  
  public $os;
  
  public $osVersion;
  
  public $package;
  
  public $packageType;
  
  public $patchedCve;
  protected $sourceVersionType = PackageVersion::class;
  protected $sourceVersionDataType = '';
  
  public $unused;
  
  public $version;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setBinarySourceInfo($binarySourceInfo)
  {
    $this->binarySourceInfo = $binarySourceInfo;
  }
  
  public function getBinarySourceInfo()
  {
    return $this->binarySourceInfo;
  }
  
  public function setBinaryVersion(PackageVersion $binaryVersion)
  {
    $this->binaryVersion = $binaryVersion;
  }
  
  public function getBinaryVersion()
  {
    return $this->binaryVersion;
  }
  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setDependencyChain($dependencyChain)
  {
    $this->dependencyChain = $dependencyChain;
  }
  
  public function getDependencyChain()
  {
    return $this->dependencyChain;
  }
  
  public function setFileLocation($fileLocation)
  {
    $this->fileLocation = $fileLocation;
  }
  
  public function getFileLocation()
  {
    return $this->fileLocation;
  }
  
  public function setHashDigest($hashDigest)
  {
    $this->hashDigest = $hashDigest;
  }
  
  public function getHashDigest()
  {
    return $this->hashDigest;
  }
  
  public function setLayerDetails(LayerDetails $layerDetails)
  {
    $this->layerDetails = $layerDetails;
  }
  
  public function getLayerDetails()
  {
    return $this->layerDetails;
  }
  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setMaintainer(Maintainer $maintainer)
  {
    $this->maintainer = $maintainer;
  }
  
  public function getMaintainer()
  {
    return $this->maintainer;
  }
  
  public function setOs($os)
  {
    $this->os = $os;
  }
  
  public function getOs()
  {
    return $this->os;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setPackage($package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
  }
  
  public function setPackageType($packageType)
  {
    $this->packageType = $packageType;
  }
  
  public function getPackageType()
  {
    return $this->packageType;
  }
  
  public function setPatchedCve($patchedCve)
  {
    $this->patchedCve = $patchedCve;
  }
  
  public function getPatchedCve()
  {
    return $this->patchedCve;
  }
  
  public function setSourceVersion(PackageVersion $sourceVersion)
  {
    $this->sourceVersion = $sourceVersion;
  }
  
  public function getSourceVersion()
  {
    return $this->sourceVersion;
  }
  
  public function setUnused($unused)
  {
    $this->unused = $unused;
  }
  
  public function getUnused()
  {
    return $this->unused;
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


class_alias(PackageData::class, 'Google_Service_OnDemandScanning_PackageData');
