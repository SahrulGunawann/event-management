<?php


namespace Google\Service\ContainerAnalysis;

class UpgradeNote extends \Google\Collection
{
  protected $collection_key = 'distributions';
  protected $distributionsType = UpgradeDistribution::class;
  protected $distributionsDataType = 'array';
  
  public $package;
  protected $versionType = Version::class;
  protected $versionDataType = '';
  protected $windowsUpdateType = WindowsUpdate::class;
  protected $windowsUpdateDataType = '';

  
  public function setDistributions($distributions)
  {
    $this->distributions = $distributions;
  }
  
  public function getDistributions()
  {
    return $this->distributions;
  }
  
  public function setPackage($package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
  }
  
  public function setVersion(Version $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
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


class_alias(UpgradeNote::class, 'Google_Service_ContainerAnalysis_UpgradeNote');
