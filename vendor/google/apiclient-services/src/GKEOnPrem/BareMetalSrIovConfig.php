<?php


namespace Google\Service\GKEOnPrem;

class BareMetalSrIovConfig extends \Google\Model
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


class_alias(BareMetalSrIovConfig::class, 'Google_Service_GKEOnPrem_BareMetalSrIovConfig');
