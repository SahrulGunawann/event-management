<?php


namespace Google\Service\GKEOnPrem;

class BareMetalMultipleNetworkInterfacesConfig extends \Google\Model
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


class_alias(BareMetalMultipleNetworkInterfacesConfig::class, 'Google_Service_GKEOnPrem_BareMetalMultipleNetworkInterfacesConfig');
