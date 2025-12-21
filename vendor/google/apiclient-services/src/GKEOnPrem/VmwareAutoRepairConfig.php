<?php


namespace Google\Service\GKEOnPrem;

class VmwareAutoRepairConfig extends \Google\Model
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


class_alias(VmwareAutoRepairConfig::class, 'Google_Service_GKEOnPrem_VmwareAutoRepairConfig');
