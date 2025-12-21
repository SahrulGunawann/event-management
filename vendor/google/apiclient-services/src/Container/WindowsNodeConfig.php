<?php


namespace Google\Service\Container;

class WindowsNodeConfig extends \Google\Model
{
  
  public const OS_VERSION_OS_VERSION_UNSPECIFIED = 'OS_VERSION_UNSPECIFIED';
  
  public const OS_VERSION_OS_VERSION_LTSC2019 = 'OS_VERSION_LTSC2019';
  
  public const OS_VERSION_OS_VERSION_LTSC2022 = 'OS_VERSION_LTSC2022';
  
  public $osVersion;

  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
}


class_alias(WindowsNodeConfig::class, 'Google_Service_Container_WindowsNodeConfig');
