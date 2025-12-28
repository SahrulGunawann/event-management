<?php


namespace Google\Service\Directory;

class ChromeOsDeviceCpuInfoLogicalCpusCStates extends \Google\Model
{
  
  public $displayName;
  
  public $sessionDuration;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setSessionDuration($sessionDuration)
  {
    $this->sessionDuration = $sessionDuration;
  }
  
  public function getSessionDuration()
  {
    return $this->sessionDuration;
  }
}


class_alias(ChromeOsDeviceCpuInfoLogicalCpusCStates::class, 'Google_Service_Directory_ChromeOsDeviceCpuInfoLogicalCpusCStates');
