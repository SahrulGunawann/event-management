<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminManualLbConfig extends \Google\Model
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


class_alias(BareMetalAdminManualLbConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminManualLbConfig');
