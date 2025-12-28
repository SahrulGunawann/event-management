<?php


namespace Google\Service\MigrationCenterAPI;

class GuestInstalledApplication extends \Google\Collection
{
  protected $collection_key = 'licenses';
  
  public $applicationName;
  
  public $installTime;
  
  public $licenses;
  
  public $path;
  
  public $vendor;
  
  public $version;

  
  public function setApplicationName($applicationName)
  {
    $this->applicationName = $applicationName;
  }
  
  public function getApplicationName()
  {
    return $this->applicationName;
  }
  
  public function setInstallTime($installTime)
  {
    $this->installTime = $installTime;
  }
  
  public function getInstallTime()
  {
    return $this->installTime;
  }
  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setVendor($vendor)
  {
    $this->vendor = $vendor;
  }
  
  public function getVendor()
  {
    return $this->vendor;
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


class_alias(GuestInstalledApplication::class, 'Google_Service_MigrationCenterAPI_GuestInstalledApplication');
