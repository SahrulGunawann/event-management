<?php


namespace Google\Service\GKEOnPrem;

class VmwareAutoResizeConfig extends \Google\Model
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


class_alias(VmwareAutoResizeConfig::class, 'Google_Service_GKEOnPrem_VmwareAutoResizeConfig');
