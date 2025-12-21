<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminMultipleNetworkInterfacesConfig extends \Google\Model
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


class_alias(BareMetalAdminMultipleNetworkInterfacesConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminMultipleNetworkInterfacesConfig');
