<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CpuInfo extends \Google\Model
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_X64 = 'X64';
  
  public $architecture;
  
  public $keylockerConfigured;
  
  public $keylockerSupported;
  
  public $maxClockSpeed;
  
  public $model;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setKeylockerConfigured($keylockerConfigured)
  {
    $this->keylockerConfigured = $keylockerConfigured;
  }
  
  public function getKeylockerConfigured()
  {
    return $this->keylockerConfigured;
  }
  
  public function setKeylockerSupported($keylockerSupported)
  {
    $this->keylockerSupported = $keylockerSupported;
  }
  
  public function getKeylockerSupported()
  {
    return $this->keylockerSupported;
  }
  
  public function setMaxClockSpeed($maxClockSpeed)
  {
    $this->maxClockSpeed = $maxClockSpeed;
  }
  
  public function getMaxClockSpeed()
  {
    return $this->maxClockSpeed;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleChromeManagementV1CpuInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CpuInfo');
