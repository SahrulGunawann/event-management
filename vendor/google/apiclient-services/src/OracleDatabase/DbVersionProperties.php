<?php


namespace Google\Service\OracleDatabase;

class DbVersionProperties extends \Google\Model
{
  
  public $isLatestForMajorVersion;
  
  public $isPreviewDbVersion;
  
  public $isUpgradeSupported;
  
  public $supportsPdb;
  
  public $version;

  
  public function setIsLatestForMajorVersion($isLatestForMajorVersion)
  {
    $this->isLatestForMajorVersion = $isLatestForMajorVersion;
  }
  
  public function getIsLatestForMajorVersion()
  {
    return $this->isLatestForMajorVersion;
  }
  
  public function setIsPreviewDbVersion($isPreviewDbVersion)
  {
    $this->isPreviewDbVersion = $isPreviewDbVersion;
  }
  
  public function getIsPreviewDbVersion()
  {
    return $this->isPreviewDbVersion;
  }
  
  public function setIsUpgradeSupported($isUpgradeSupported)
  {
    $this->isUpgradeSupported = $isUpgradeSupported;
  }
  
  public function getIsUpgradeSupported()
  {
    return $this->isUpgradeSupported;
  }
  
  public function setSupportsPdb($supportsPdb)
  {
    $this->supportsPdb = $supportsPdb;
  }
  
  public function getSupportsPdb()
  {
    return $this->supportsPdb;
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


class_alias(DbVersionProperties::class, 'Google_Service_OracleDatabase_DbVersionProperties');
