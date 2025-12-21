<?php


namespace Google\Service\Container;

class IdentityServiceConfig extends \Google\Model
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


class_alias(IdentityServiceConfig::class, 'Google_Service_Container_IdentityServiceConfig');
