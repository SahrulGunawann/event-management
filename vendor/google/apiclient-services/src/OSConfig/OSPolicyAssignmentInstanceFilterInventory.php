<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentInstanceFilterInventory extends \Google\Model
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


class_alias(OSPolicyAssignmentInstanceFilterInventory::class, 'Google_Service_OSConfig_OSPolicyAssignmentInstanceFilterInventory');
