<?php


namespace Google\Service\GKEOnPrem;

class BareMetalManualLbConfig extends \Google\Model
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


class_alias(BareMetalManualLbConfig::class, 'Google_Service_GKEOnPrem_BareMetalManualLbConfig');
