<?php


namespace Google\Service\OSConfig;

class OSPolicyInventoryFilter extends \Google\Model
{
  
  public $osShortName;
  
  public $osVersion;

  
  public function setOsShortName($osShortName)
  {
    $this->osShortName = $osShortName;
  }
  
  public function getOsShortName()
  {
    return $this->osShortName;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
}


class_alias(OSPolicyInventoryFilter::class, 'Google_Service_OSConfig_OSPolicyInventoryFilter');
