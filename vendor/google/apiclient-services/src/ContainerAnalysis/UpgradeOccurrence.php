<?php


namespace Google\Service\ContainerAnalysis;

class UpgradeOccurrence extends \Google\Model
{
  protected $distributionType = UpgradeDistribution::class;
  protected $distributionDataType = '';
  
  public $package;
  protected $parsedVersionType = Version::class;
  protected $parsedVersionDataType = '';
  protected $windowsUpdateType = WindowsUpdate::class;
  protected $windowsUpdateDataType = '';

  
  public function setDistribution(UpgradeDistribution $distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  
  public function setPackage($package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
  }
  
  public function setParsedVersion(Version $parsedVersion)
  {
    $this->parsedVersion = $parsedVersion;
  }
  
  public function getParsedVersion()
  {
    return $this->parsedVersion;
  }
  
  public function setWindowsUpdate(WindowsUpdate $windowsUpdate)
  {
    $this->windowsUpdate = $windowsUpdate;
  }
  
  public function getWindowsUpdate()
  {
    return $this->windowsUpdate;
  }
}


class_alias(UpgradeOccurrence::class, 'Google_Service_ContainerAnalysis_UpgradeOccurrence');
