<?php


namespace Google\Service\MigrationCenterAPI;

class GuestOsDetails extends \Google\Model
{
  public const FAMILY_OS_FAMILY_UNKNOWN = 'OS_FAMILY_UNKNOWN';
  
  public const FAMILY_OS_FAMILY_WINDOWS = 'OS_FAMILY_WINDOWS';
  
  public const FAMILY_OS_FAMILY_LINUX = 'OS_FAMILY_LINUX';
  
  public const FAMILY_OS_FAMILY_UNIX = 'OS_FAMILY_UNIX';
  protected $configType = GuestConfigDetails::class;
  protected $configDataType = '';
  
  public $family;
  
  public $osName;
  protected $runtimeType = GuestRuntimeDetails::class;
  protected $runtimeDataType = '';
  
  public $version;

  
  public function setConfig(GuestConfigDetails $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setFamily($family)
  {
    $this->family = $family;
  }
  
  public function getFamily()
  {
    return $this->family;
  }
  
  public function setOsName($osName)
  {
    $this->osName = $osName;
  }
  
  public function getOsName()
  {
    return $this->osName;
  }
  
  public function setRuntime(GuestRuntimeDetails $runtime)
  {
    $this->runtime = $runtime;
  }
  
  public function getRuntime()
  {
    return $this->runtime;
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


class_alias(GuestOsDetails::class, 'Google_Service_MigrationCenterAPI_GuestOsDetails');
