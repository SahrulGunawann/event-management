<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminMetalLbConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(VmwareAdminMetalLbConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminMetalLbConfig');
